<?php
require_once __DIR__ . '/../Core/Interfaces/IUserRepository.php';
require_once 'Database.php';

class UserRepository implements IUserRepository {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($user) {
        $sql = "INSERT INTO users (username, email, password)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $user->username,
            $user->email,
            password_hash($user->password, PASSWORD_DEFAULT)
        ]);
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}