<?php
require_once '../config/Database.php';

class Note {
    private $conn;

    private function getAppreciation($note) {
        switch (true) {
            case ($note >= 16):
                return "Excellent";
            case ($note >= 14):
                return "Très bien";
            case ($note >= 12):
                return "Bien";
            case ($note >= 10):
                return "Passable";
            default:
                return "Insuffisant";
        }
    }
    
    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function create($user_id, $matiere, $note, $date_note) {
        if (!is_numeric($note) || $note < 0 || $note > 20) return false;
    
        $appreciation = $this->getAppreciation($note);
    
        $sql = "INSERT INTO notes (user_id, matiere, note, date_note, appreciation) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
    
        $stmt->bind_param("isdss", $user_id, $matiere, $note, $date_note, $appreciation);
    
        return $stmt->execute();
    }
    

    public function getNotesByUser($user_id) {
        $sql = "SELECT * FROM notes WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result === false) return false;

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateNote($note_id, $note) {
        $sql = "UPDATE notes SET note = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("di", $note, $note_id);

        return $stmt->execute();
    }

    public function deleteNote($note_id) {
        $sql = "DELETE FROM notes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $note_id);

        return $stmt->execute();
    }
}

