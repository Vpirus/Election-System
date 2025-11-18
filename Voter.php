<?php
require_once "Database.php";

class Voter {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Register a voter
    public function create($password, $fname, $mname, $lname, $dob, $status = 'active') {
        $stmt = $this->conn->prepare("
            INSERT INTO voters (voterPassword, voterFName, voterMName, voterLName, voterDOB, voterStatus)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssss", $password, $fname, $mname, $lname, $dob, $status);
        return $stmt->execute();
    }

    // Get all voters
    public function getAll() {
        $sql = "SELECT * FROM voters";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get voter by ID
    public function getById($voterID) {
        $stmt = $this->conn->prepare("SELECT * FROM voters WHERE voterID = ?");
        $stmt->bind_param("i", $voterID);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Set 'voted = true'
    public function markAsVoted($voterID) {
        $stmt = $this->conn->prepare("UPDATE voters SET voted = 1 WHERE voterID = ?");
        $stmt->bind_param("i", $voterID);
        return $stmt->execute();
    }
}
