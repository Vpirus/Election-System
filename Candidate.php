<?php
require_once "Database.php";

class Candidate {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Add a candidate
    public function create($posID, $fname, $mname, $lname, $status = 'open') {
        $stmt = $this->conn->prepare("
            INSERT INTO candidates (posID, candFName, candMName, candLName, candStatus)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $posID, $fname, $mname, $lname, $status);
        return $stmt->execute();
    }

    // Get all candidates for a position
    public function getByPosition($posID) {
        $stmt = $this->conn->prepare("SELECT * FROM candidates WHERE posID = ?");
        $stmt->bind_param("i", $posID);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get candidate by ID
    public function getById($candID) {
        $stmt = $this->conn->prepare("SELECT * FROM candidates WHERE candID = ?");
        $stmt->bind_param("i", $candID);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
