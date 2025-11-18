<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

$id = intval($_GET['id'] ?? 0);
if($id <= 0){ header('Location: positions_list.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['postName'] ?? '');
    $num = intval($_POST['numOfPositions'] ?? 1);
    $status = $_POST['postStatus'] ?? 'open';
    if($name === '') $msg = "Name required.";
    else {
        $stmt = $db->prepare("UPDATE positions SET postName = ?, numOfPositions = ?, postStatus = ? WHERE postID = ?");
        $stmt->bind_param("sisi", $name, $num, $status, $id);
        if($stmt->execute()) $msg = "Updated.";
        else $msg = "Error: ".$db->error;
        $stmt->close();
    }
}

$stmt = $db->prepare("SELECT * FROM positions WHERE postID = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$p){ header('Location: positions_list.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Update Position</title></head><body>
  <h2>Update Position #<?= $id ?></h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>Position Name<br><input name="postName" value="<?=htmlspecialchars($p['postName'])?>"></label><br><br>
    <label>Number of Positions<br><input name="numOfPositions" type="number" min="1" value="<?=htmlspecialchars($p['numOfPositions'])?>"></label><br><br>
    <label>Status<br>
      <select name="postStatus">
        <option value="open" <?= $p['postStatus']=='open'?'selected':'' ?>>open</option>
        <option value="closed" <?= $p['postStatus']=='closed'?'selected':'' ?>>closed</option>
      </select>
    </label><br><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="positions_list.php">Back</a></p>
</body>
</html>
