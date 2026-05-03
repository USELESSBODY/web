<?php
// backend/services/MessageService.php

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../factory/ModelFactory.php';

class MessageService {
    private mysqli $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    /**
     * Save a contact message
     */
    public function save(string $name, string $email, string $message): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('sss', $name, $email, $message);
        return $stmt->execute();
    }

    /**
     * Get all messages for admin
     */
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM messages ORDER BY created_at DESC");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = ModelFactory::createMessage($row);
        }
        return $rows;
    }
}
