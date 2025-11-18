<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $password = trim($_POST['voterPassword'] ?? '');
    $fname = trim($_POST['voterFName'] ?? '');
    $mname = trim($_POST['voterMName'] ?? '');
    $lname = trim($_POST['voterLName'] ?? '');
    $dob = $_POST['voterDOB'] ?? '';
    $status = $_POST['voterStatus'] ?? 'active';
    if($password==''||$fname==''||$lname==''||$dob=='') $msg = "All required.";
    else {
        // store hashed password
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO voters (voterPassword, voterFName, voterMName, voterLName, voterDOB, voterStatus) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $hash, $fname, $mname, $lname, $dob, $status);
        if($stmt->execute()) $msg = "Voter added.";
        else $msg = "Error: ".$db->error;
        $stmt->close();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Voter</title></head><body>
  <h2>Add Voter</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>Password (will be hashed)<br><input name="voterPassword" type="password"></label><br><br>
    <label>First Name<br><input name="voterFName"></label><br><br>
    <label>Middle<br><input name="voterMName"></label><br><br>
    <label>Last Name<br><input name="voterLName"></label><br><br>
    <label>DOB<br><input name="voterDOB" type="date"></label><br><br>
    <label>Status<br><select name="voterStatus"><option value="active">active</option><option value="inactive">inactive</option></select></label><br><br>
    <button type="submit">Create</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
