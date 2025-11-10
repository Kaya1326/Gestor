<?php
require_once __DIR__ . '/../config.php';

class Database {
    private $pdo;
    
    public function __construct() {
        $dsn = "mysql:host=" . env('DB_HOST') . 
               ";port=" . env('DB_PORT') . 
               ";dbname=" . env('DB_DATABASE') . 
               ";charset=" . env('CHARSET', 'utf8mb4');
        
        try {
            $this->pdo = new PDO($dsn, env('DB_USERNAME'), env('DB_PASSWORD'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    // Obtener todas las tareas
    public function getTasks() {
        $sql = "SELECT t.*, c.name as category_name, c.color 
                FROM tasks t 
                LEFT JOIN categories c ON t.category_id = c.id 
                ORDER BY t.created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener todas las categorías
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    
    // Contar tareas por estado
    public function getTaskStats() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(is_completed) as completed,
                COUNT(*) - SUM(is_completed) as pending
                FROM tasks";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch();
    }
}

$database = new Database();
$pdo = $database->getConnection();
?>