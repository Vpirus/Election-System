<?php
require_once "Database.php";
$db = (new Database())->connect();
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $voterID = intval($_POST['voterID'] ?? 0);
    $password = $_POST['voterPassword'] ?? '';
    if(!$voterID || $password=='') $msg = "ID and password required.";
    else {
        $stmt = $db->prepare("SELECT voterID, voterPassword, voterStatus, voted FROM voters WHERE voterID = ?");
        $stmt->bind_param("i",$voterID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if(!$row) $msg = "Voter not found.";
        else if($row['voterStatus'] !== 'active') $msg = "Voter not active.";
        else if($row['voted']) $msg = "You have already voted.";
        else if(!password_verify($password, $row['voterPassword'])) $msg = "Invalid password.";
        else {
            // success - redirect to voting page
            session_start();
            $_SESSION['voterID'] = $row['voterID'];
            header('Location: voting_page.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Voter Login</title></head><body>
  <h2>Voter Login</h2>
  <?php if($msg) echo "<p>$msg</p>"; ?>
  <form method="post">
    <label>Voter ID<br><input name="voterID" type="number"></label><br><br>
    <label>Password<br><input name="voterPassword" type="password"></label><br><br>
    <button type="submit">Login</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
