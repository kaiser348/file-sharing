<?php
require_once 'config.php';

class Database {
    private $pdo;
    
    public function __construct() {
        try {
            
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    private function createTables() {
        $sql = "
            CREATE TABLE IF NOT EXISTS files (
                id INT AUTO_INCREMENT PRIMARY KEY,
                filename VARCHAR(255) NOT NULL,
                original_name VARCHAR(255) NOT NULL,
                mime_type VARCHAR(100) NOT NULL,
                size INT NOT NULL,
                storage_path VARCHAR(500) NOT NULL,
                token VARCHAR(64) UNIQUE NOT NULL,
                created_at DATETIME NOT NULL,
                expires_at DATETIME NOT NULL,
                download_count INT DEFAULT 0,
                is_archive TINYINT DEFAULT 0,
                code_hash VARCHAR(255) NULL,
                INDEX idx_token (token),
                INDEX idx_expires_at (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";
        
        $this->pdo->exec($sql);
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function insertFile($data) {
        $sql = "INSERT INTO files (filename, original_name, mime_type, size, storage_path, token, created_at, expires_at, is_archive, code_hash) 
                VALUES (:filename, :original_name, :mime_type, :size, :storage_path, :token, :created_at, :expires_at, :is_archive, :code_hash)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function getFileByToken($token) {
        $sql = "SELECT * FROM files WHERE token = :token";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function incrementDownloadCount($id) {
        $sql = "UPDATE files SET download_count = download_count + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    public function deleteFile($id) {
        $sql = "DELETE FROM files WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    public function getExpiredFiles() {
        $sql = "SELECT * FROM files WHERE expires_at < NOW()";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}