<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

if(isset($_GET['deactivate'])){
    $id = intval($_GET['deactivate']);
    $stmt = $db->prepare("UPDATE voters SET voterStatus='inactive' WHERE voterID=?");
    $stmt->bind_param("i",$id); $stmt->execute(); $stmt->close();
    $msg = "Voter deactivated.";
}

$res = $db->query("SELECT * FROM voters ORDER BY voterID DESC");
$voters = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Voters</title></head><body>
  <h2>Voters</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th><th>DOB</th><th>Status</th><th>Voted</th><th>Actions</th></tr>
    <?php foreach($voters as $v): ?>
      <tr>
        <td><?= $v['voterID'] ?></td>
        <td><?= htmlspecialchars($v['voterFName'].' '.$v['voterMName'].' '.$v['voterLName']) ?></td>
        <td><?= $v['voterDOB'] ?></td>
        <td><?= htmlspecialchars($v['voterStatus']) ?></td>
        <td><?= $v['voted'] ? 'Yes' : 'No' ?></td>
        <td>
          <a href="voters_update.php?id=<?= $v['voterID'] ?>">Edit</a> |
          <?php if($v['voterStatus'] !== 'inactive'): ?>
            <a href="voters_list.php?deactivate=<?= $v['voterID'] ?>" onclick="return confirm('Deactivate?')">Deactivate</a>
          <?php else: ?> inactive <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">Back</a></p>
</body>
</html>
