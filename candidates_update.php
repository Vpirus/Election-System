<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

$id = intval($_GET['id'] ?? 0);
if($id<=0) header('Location: candidates_list.php');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $posID = intval($_POST['posID'] ?? 0);
    $fname = trim($_POST['candFName'] ?? '');
    $mname = trim($_POST['candMName'] ?? '');
    $lname = trim($_POST['candLName'] ?? '');
    $status = $_POST['candStatus'] ?? 'open';
    if(!$posID || $fname=='' || $lname=='') $msg = "Required.";
    else {
        $stmt = $db->prepare("UPDATE candidates SET posID=?, candFName=?, candMName=?, candLName=?, candStatus=? WHERE candID=?");
        $stmt->bind_param("issssi",$posID,$fname,$mname,$lname,$status,$id);
        if($stmt->execute()) $msg = "Updated.";
        else $msg = "Error: " . $db->error;
        $stmt->close();
    }
}

// fetch candidate and positions
$stmt = $db->prepare("SELECT * FROM candidates WHERE candID = ?");
$stmt->bind_param("i",$id); $stmt->execute();
$c = $stmt->get_result()->fetch_assoc(); $stmt->close();
$posRes = $db->query("SELECT postID, postName FROM positions ORDER BY postName");
$positions = $posRes->fetch_all(MYSQLI_ASSOC);
if(!$c) header('Location: candidates_list.php');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Candidate</title></head><body>
  <h2>Edit Candidate #<?= $id ?></h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>Position<br>
      <select name="posID">
        <?php foreach($positions as $p): ?>
          <option value="<?= $p['postID'] ?>" <?= $p['postID']==$c['posID']?'selected':'' ?>><?= htmlspecialchars($p['postName']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br><br>
    <label>First<br><input name="candFName" value="<?=htmlspecialchars($c['candFName'])?>"></label><br><br>
    <label>Middle<br><input name="candMName" value="<?=htmlspecialchars($c['candMName'])?>"></label><br><br>
    <label>Last<br><input name="candLName" value="<?=htmlspecialchars($c['candLName'])?>"></label><br><br>
    <label>Status<br>
      <select name="candStatus"><option value="open" <?= $c['candStatus']=='open'?'selected':'' ?>>open</option><option value="closed" <?= $c['candStatus']=='closed'?'selected':'' ?>>closed</option></select>
    </label><br><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="candidates_list.php">Back</a></p>
</body>
</html>
