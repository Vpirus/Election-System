<?php
require_once "Database.php";

class Vote {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Cast a vote
    public function create($postID, $voterID, $candID) {
        $stmt = $this->conn->prepare("
            INSERT INTO votes (postID, voterID, candID)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iii", $postID, $voterID, $candID);
        return $stmt->execute();
    }

    // Get votes by position
    public function getVotesByPosition($postID) {
        $stmt = $this->conn->prepare("
            SELECT v.*, c.candFName, c.candLName
            FROM votes v
            JOIN candidates c ON v.candID = c.candID
            WHERE v.postID = ?
        ");
        $stmt->bind_param("i", $postID);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Count votes for a candidate
    public function countVotes($candID) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS totalVotes FROM votes WHERE candID = ?");
        $stmt->bind_param("i", $candID);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
