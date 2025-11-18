<?php
require_once "Database.php";

class Position {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Create a new position
    public function create($postName, $numOfPositions = 1, $postStatus = 'open') {
        $stmt = $this->conn->prepare("
            INSERT INTO positions (postName, numOfPositions, postStatus)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("sis", $postName, $numOfPositions, $postStatus);
        return $stmt->execute();
    }

    // Get all positions
    public function getAll() {
        $sql = "SELECT * FROM positions";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get a position by ID
    public function getById($postID) {
        $stmt = $this->conn->prepare("SELECT * FROM positions WHERE postID = ?");
        $stmt->bind_param("i", $postID);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
