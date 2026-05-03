<?php
// backend/services/OrderService.php

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../factory/ModelFactory.php';

class OrderService {
    private mysqli $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    /**
     * Get all orders, newest first
     */
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM orders ORDER BY order_date DESC");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return ModelFactory::createOrders($rows);
    }

    /**
     * Place a new order
     */
    public function place(string $customerName, string $customerEmail, string $productName, int $productId, float $price): int {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (customer_name, customer_email, product_name, product_id, price) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssid', $customerName, $customerEmail, $productName, $productId, $price);
        $stmt->execute();
        return (int)$this->conn->insert_id;
    }

    /**
     * Get total count and revenue
     */
    public function getStats(): array {
        $result = $this->conn->query("SELECT COUNT(*) as total, SUM(price) as revenue FROM orders");
        return $result->fetch_assoc();
    }

    /**
     * Update order status
     */
    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        return $stmt->execute();
    }
}
