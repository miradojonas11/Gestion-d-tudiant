<?php
class Database {
    private static \ = null;
    private \;
    
    private function __construct() {
        \ = require_once APP_ROOT . '/config/database.php';
        
        try {
            \ = "mysql:host={\['host']};dbname={\['database']};charset={\['charset']}";
            \->connection = new PDO(\, \['username'], \['password']);
            \->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch (PDOException \) {
            die("Erreur de connexion: " . \->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::\ === null) {
            self::\ = new Database();
        }
        return self::\->connection;
    }
}
