<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';
// Deactivate (soft by changing postStatus)
if(isset($_GET['deactivate'])){
    $id = intval($_GET['deactivate']);
    $stmt = $db->prepare("UPDATE positions SET postStatus = 'closed' WHERE postID = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    $msg = "Position deactivated.";
}

// fetch all
$res = $db->query("SELECT * FROM positions ORDER BY postID DESC");
$positions = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Positions</title></head><body>
  <h2>Positions</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Name</th><th>Slots</th><th>Status</th><th>Actions</th></tr>
    <?php foreach($positions as $p): ?>
      <tr>
        <td><?=htmlspecialchars($p['postID'])?></td>
        <td><?=htmlspecialchars($p['postName'])?></td>
        <td><?=htmlspecialchars($p['numOfPositions'])?></td>
        <td><?=htmlspecialchars($p['postStatus'])?></td>
        <td>
          <a href="positions_update.php?id=<?= $p['postID'] ?>">Edit</a> |
          <?php if($p['postStatus'] !== 'closed'): ?>
            <a href="positions_list.php?deactivate=<?= $p['postID'] ?>" onclick="return confirm('Deactivate?')">Deactivate</a>
          <?php else: ?>
            closed
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">Back</a></p>
</body></html>
