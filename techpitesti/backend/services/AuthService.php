<?php
// backend/services/AuthService.php

require_once __DIR__ . '/../classes/Database.php';

class AuthService {
    private mysqli $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Attempt login with username and password
     */
    public function login(string $username, string $password): bool {
        $stmt = $this->conn->prepare("SELECT password_hash FROM admin_users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['admin'] = $username;
            $_SESSION['admin_logged_at'] = time();
            return true;
        }
        return false;
    }

    /**
     * Logout admin
     */
    public function logout(): void {
        session_destroy();
    }

    /**
     * Check if admin is logged in
     */
    public function isLoggedIn(): bool {
        return isset($_SESSION['admin']);
    }

    /**
     * Require admin or redirect
     */
    public function requireAdmin(string $redirectTo = '/techpitesti/frontend/admin/login.php'): void {
        if (!$this->isLoggedIn()) {
            header("Location: $redirectTo");
            exit();
        }
    }
}
