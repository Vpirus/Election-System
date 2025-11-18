<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

if(isset($_GET['deactivate'])){
    $id = intval($_GET['deactivate']);
    $stmt = $db->prepare("UPDATE candidates SET candStatus = 'closed' WHERE candID = ?");
    $stmt->bind_param("i",$id); $stmt->execute(); $stmt->close();
    $msg = "Candidate deactivated.";
}

// Join positions
$sql = "SELECT c.*, p.postName FROM candidates c LEFT JOIN positions p ON c.posID = p.postID ORDER BY c.candID DESC";
$res = $db->query($sql);
$cands = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Candidates</title></head><body>
  <h2>Candidates</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th><th>Position</th><th>Status</th><th>Actions</th></tr>
    <?php foreach($cands as $c): ?>
      <tr>
        <td><?= $c['candID'] ?></td>
        <td><?= htmlspecialchars($c['candFName'].' '.$c['candMName'].' '.$c['candLName']) ?></td>
        <td><?= htmlspecialchars($c['postName']) ?></td>
        <td><?= htmlspecialchars($c['candStatus']) ?></td>
        <td>
          <a href="candidates_update.php?id=<?= $c['candID'] ?>">Edit</a> |
          <?php if($c['candStatus'] !== 'closed'): ?>
            <a href="candidates_list.php?deactivate=<?= $c['candID'] ?>" onclick="return confirm('Deactivate?')">Deactivate</a>
          <?php else: ?> closed <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">Back</a></p>
</body>
</html>
