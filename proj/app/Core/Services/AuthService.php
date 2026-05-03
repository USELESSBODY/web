<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../../Data/UserRepository.php';

class AuthService {

    private $repo;

    public function __construct() {
        $this->repo = new UserRepository();
    }

    public function register($username, $email, $password) {
        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->password = $password;

        return $this->repo->create($user);
    }

    public function login($email, $password) {
        $user = $this->repo->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    public function getUserByEmail($email) {
        return $this->repo->findByEmail($email);
    }
}