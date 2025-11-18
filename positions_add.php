<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $postName = trim($_POST['postName'] ?? '');
    $num = intval($_POST['numOfPositions'] ?? 1);
    $status = $_POST['postStatus'] ?? 'open';
    if($postName === ''){
        $msg = "Position name required.";
    } else {
        $stmt = $db->prepare("INSERT INTO positions (postName, numOfPositions, postStatus) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $postName, $num, $status);
        if($stmt->execute()) $msg = "Position added.";
        else $msg = "Error: " . $db->error;
        $stmt->close();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Position</title></head><body>
  <h2>Add Position</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>Position Name<br><input name="postName"></label><br><br>
    <label>Number of Positions<br><input name="numOfPositions" type="number" min="1" value="1"></label><br><br>
    <label>Status<br>
      <select name="postStatus">
        <option value="open">open</option>
        <option value="closed">closed</option>
      </select>
    </label><br><br>
    <button type="submit">Create</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
