<?php
require_once BASE_PATH . 'config/database.php';

class Order {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create($data) {
        $query = "INSERT INTO orders (user_id, total, status) VALUES (:user_id, :total, 'pending')";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':total', $data['total']);
        return $stmt->execute();
    }
}
?>