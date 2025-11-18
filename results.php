<?php
require_once "Database.php";
$db = (new Database())->connect();

// For each position, list candidates and their total votes + percentage
$posRes = $db->query("SELECT * FROM positions ORDER BY postID");
$positions = $posRes->fetch_all(MYSQLI_ASSOC);

$allData = [];
foreach($positions as $pos){
    $pid = $pos['postID'];
    // total votes cast for this position (sum)
    $totalRes = $db->prepare("SELECT COUNT(*) AS total FROM votes WHERE postID = ?");
    $totalRes->bind_param("i",$pid); $totalRes->execute();
    $total = intval($totalRes->get_result()->fetch_assoc()['total']); $totalRes->close();

    $candStmt = $db->prepare("SELECT candID, candFName, candMName, candLName, (SELECT COUNT(*) FROM votes v WHERE v.candID = c.candID) AS votes FROM candidates c WHERE posID = ? ORDER BY votes DESC");
    $candStmt->bind_param("i",$pid); $candStmt->execute();
    $cands = $candStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $candStmt->close();

    $allData[] = ['position'=>$pos, 'total'=>$total, 'candidates'=>$cands];
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Results</title></head><body>
  <h2>Election Results</h2>
  <?php foreach($allData as $block): 
    $pos = $block['position'];
    $total = $block['total'];
  ?>
    <h3><?= htmlspecialchars($pos['postName']) ?></h3>
    <table border="1" cellpadding="6">
      <tr><th>Candidate</th><th>Total Votes</th><th>Voting %</th></tr>
      <?php foreach($block['candidates'] as $c): 
          $pct = ($total>0) ? round(($c['votes'] / $total) * 100, 2) : 0;
      ?>
        <tr>
          <td><?= htmlspecialchars($c['candFName'].' '.$c['candMName'].' '.$c['candLName']) ?></td>
          <td><?= $c['votes'] ?></td>
          <td><?= $pct ?>%</td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endforeach; ?>
  <p><a href="index.php">Back</a></p>
</body>
</html>
