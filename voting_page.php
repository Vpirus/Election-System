<?php
session_start();
if(!isset($_SESSION['voterID'])){ header('Location: voting_login.php'); exit; }
$voterID = intval($_SESSION['voterID']);

require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

// fetch positions and their candidates
$posRes = $db->query("SELECT * FROM positions WHERE postStatus='open' ORDER BY postID");
$positions = $posRes->fetch_all(MYSQLI_ASSOC);

// build candidates grouped by position
$candidatesByPos = [];
$stmt = $db->prepare("SELECT * FROM candidates WHERE posID = ? AND candStatus='open' ORDER BY candID");
foreach($positions as $pos){
    $pid = $pos['postID'];
    $stmt->bind_param("i",$pid);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $candidatesByPos[$pid] = $res;
}
$stmt->close();

// POST: submit votes
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // expected: votes is array like votes[postID] => array(candID,...)
    $db->begin_transaction();
    $ok = true;
    foreach($positions as $pos){
        $pid = $pos['postID'];
        $selected = $_POST['votes'][$pid] ?? [];
        if(!is_array($selected)) $selected = [$selected];
        // validate number of selections
        $allowed = intval($pos['numOfPositions'] ?? 1);
        if(count($selected) > $allowed){ $ok = false; $msg = "Too many selections for {$pos['postName']}."; break; }
        foreach($selected as $candID){
            $candID = intval($candID);
            if($candID<=0) continue;
            // verify candidate belongs to pos and is open
            $vstmt = $db->prepare("SELECT candID FROM candidates WHERE candID = ? AND posID = ? AND candStatus='open'");
            $vstmt->bind_param("ii",$candID,$pid);
            $vstmt->execute();
            $exists = $vstmt->get_result()->fetch_assoc();
            $vstmt->close();
            if(!$exists){ $ok = false; $msg = "Invalid candidate selection."; break 2; }
            // insert vote
            $ist = $db->prepare("INSERT INTO votes (postID, voterID, candID) VALUES (?, ?, ?)");
            $ist->bind_param("iii",$pid,$voterID,$candID);
            if(!$ist->execute()){ $ok = false; $msg = "Failed to record vote."; $ist->close(); break 2; }
            $ist->close();
        }
    }
    if($ok){
        // mark voter as having voted
        $ust = $db->prepare("UPDATE voters SET voted = 1 WHERE voterID = ?");
        $ust->bind_param("i",$voterID);
        $ust->execute();
        $ust->close();
        $db->commit();
        $msg = "Votes recorded. Thank you!";
        // destroy session to prevent re-vote
        session_unset(); session_destroy();
    } else {
        $db->rollback();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Vote</title>
<script>
function limitCheckboxes(name, limit){
  const checkboxes = document.querySelectorAll('input[data-pos="'+name+'"]');
  checkboxes.forEach(cb=>{
    cb.addEventListener('change', ()=>{
      const checked = Array.from(checkboxes).filter(c=>c.checked);
      if(checked.length > limit){
        cb.checked = false;
        alert('You can select up to ' + limit + ' for this position.');
      }
    });
  });
}
window.addEventListener('DOMContentLoaded', ()=>{
  <?php foreach($positions as $pos): ?>
    limitCheckboxes('<?= $pos['postID'] ?>', <?= intval($pos['numOfPositions']) ?>);
  <?php endforeach; ?>
});
</script>
</head><body>
  <h2>Voting Page</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <?php foreach($positions as $pos): 
      $pid = $pos['postID'];
      $allowed = intval($pos['numOfPositions'] ?? 1);
      $cands = $candidatesByPos[$pid];
    ?>
      <fieldset style="margin-bottom:18px">
        <legend><?=htmlspecialchars($pos['postName'])?> (Select up to <?= $allowed ?>)</legend>
        <?php if(empty($cands)): ?>
          <p>No candidates for this position.</p>
        <?php else: foreach($cands as $c): ?>
          <label style="display:block">
            <input type="checkbox" name="votes[<?= $pid ?>][]" value="<?= $c['candID'] ?>" data-pos="<?= $pid ?>">
            <?= htmlspecialchars($c['candFName'].' '.$c['candMName'].' '.$c['candLName']) ?>
          </label>
        <?php endforeach; endif; ?>
      </fieldset>
    <?php endforeach; ?>
    <button type="submit">Submit Votes</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
