<?php
class OrderSystem {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getVariants() {
        $this->db->query("SELECT * FROM variants LIMIT 8");
        return $this->db->resultSet();
    }
    
    public function generateOrderCode() {
        return "ROJA-" . date("Ymd") . "-" . rand(1000, 9999);
    }
    
    public function createOrder($data) {
        try {
            $orderCode = $this->generateOrderCode();
            
            // Insert customer
            $this->db->query("INSERT INTO customers (name, phone, address) VALUES (:name, :phone, :address)");
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':phone', $data['phone']);
            $this->db->bind(':address', $data['address']);
            $this->db->execute();
            $customerId = $this->db->lastInsertId();
            
            // Insert order
            $this->db->query("INSERT INTO orders (order_code, customer_id, total, status) VALUES (:code, :cid, :total, 'pending')");
            $this->db->bind(':code', $orderCode);
            $this->db->bind(':cid', $customerId);
            $this->db->bind(':total', $data['total']);
            $this->db->execute();
            
            return ['success' => true, 'code' => $orderCode];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public function getOrders() {
        $this->db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
        return $this->db->resultSet();
    }
    
    public function getStats() {
        $this->db->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()");
        return $this->db->single();
    }
}
?>