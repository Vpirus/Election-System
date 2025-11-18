<?php
// index.php - main menu
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Election System - Dashboard</title>
  <style>
    body{font-family:Arial;background:#f5f6fa}
    .wrap{max-width:900px;margin:40px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,.08)}
    h1{text-align:center}
    .grid{display:flex;flex-wrap:wrap;gap:12px}
    .card{flex:1 1 280px;padding:12px;border-left:6px solid #2d8cff;background:#fafcff;border-radius:6px}
    a.btn{display:inline-block;margin-top:8px;padding:8px 12px;background:#2d8cff;color:#fff;text-decoration:none;border-radius:4px}
  </style>
</head>
<body>
<div class="wrap">
  <h1>Election System - Dashboard</h1>

  <div class="grid">
    <div class="card">
      <h3>Positions</h3>
      <p>Manage positions (add/update/deactivate)</p>
      <a class="btn" href="positions_add.php">Add Position</a>
      <a class="btn" href="positions_list.php">List / Edit Positions</a>
    </div>

    <div class="card">
      <h3>Candidates</h3>
      <p>Manage candidates</p>
      <a class="btn" href="candidates_add.php">Add Candidate</a>
      <a class="btn" href="candidates_list.php">List / Edit Candidates</a>
    </div>

    <div class="card">
      <h3>Voters</h3>
      <p>Manage voters</p>
      <a class="btn" href="voters_add.php">Add Voter</a>
      <a class="btn" href="voters_list.php">List / Edit Voters</a>
    </div>

    <div class="card">
      <h3>Voting</h3>
      <p>Voter login and voting UI</p>
      <a class="btn" href="voting_login.php">Start Voting</a>
    </div>

    <div class="card">
      <h3>Results</h3>
      <p>View total votes & percentages</p>
      <a class="btn" href="results.php">View Results</a>
      <a class="btn" href="winners.php">View Winners</a>
    </div>
  </div>
</div>
</body>
</html>
