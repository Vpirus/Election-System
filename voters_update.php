<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

$id = intval($_GET['id'] ?? 0);
if($id<=0) header('Location: voters_list.php');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fname = trim($_POST['voterFName'] ?? '');
    $mname = trim($_POST['voterMName'] ?? '');
    $lname = trim($_POST['voterLName'] ?? '');
    $dob = $_POST['voterDOB'] ?? '';
    $status = $_POST['voterStatus'] ?? 'active';
    if($fname==''||$lname==''||$dob=='') $msg="Required";
    else{
        $stmt = $db->prepare("UPDATE voters SET voterFName=?, voterMName=?, voterLName=?, voterDOB=?, voterStatus=? WHERE voterID=?");
        $stmt->bind_param("sssssi",$fname,$mname,$lname,$dob,$status,$id);
        if($stmt->execute()) $msg="Updated.";
        else $msg="Error: ".$db->error;
        $stmt->close();
    }
}

$stmt = $db->prepare("SELECT * FROM voters WHERE voterID = ?");
$stmt->bind_param("i",$id); $stmt->execute();
$v = $stmt->get_result()->fetch_assoc(); $stmt->close();
if(!$v) header('Location: voters_list.php');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Voter</title></head><body>
  <h2>Edit Voter #<?= $id ?></h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>First Name<br><input name="voterFName" value="<?=htmlspecialchars($v['voterFName'])?>"></label><br><br>
    <label>Middle<br><input name="voterMName" value="<?=htmlspecialchars($v['voterMName'])?>"></label><br><br>
    <label>Last<br><input name="voterLName" value="<?=htmlspecialchars($v['voterLName'])?>"></label><br><br>
    <label>DOB<br><input name="voterDOB" type="date" value="<?=htmlspecialchars($v['voterDOB'])?>"></label><br><br>
    <label>Status<br>
      <select name="voterStatus"><option value="active" <?= $v['voterStatus']=='active'?'selected':'' ?>>active</option><option value="inactive" <?= $v['voterStatus']=='inactive'?'selected':'' ?>>inactive</option></select>
    </label><br><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="voters_list.php">Back</a></p>
</body>
</html>
