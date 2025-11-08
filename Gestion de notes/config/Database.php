<?php
class Database {
    private $host = "localhost";
    private $db_name = "gestionNotes";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            echo "Erreur de connexion : " . $this->conn->connect_error;
            return null;
        }

        return $this->conn;
    }

    public function NumberUser($role) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = ?");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $result['total'];
    }
}
?>
