<?php
require_once __DIR__ . '/../../Core/Services/AuthService.php';

class AuthController {

    private $service;

    public function __construct() {
        $this->service = new AuthService();
    }

    public function signup() {
        if ($_POST) {
            $this->service->register(
                $_POST['username'],
                $_POST['email'],
                $_POST['password']
            );
            echo "User registered!";
        }
    }

    public function login() {
        if ($_POST) {
            $user = $this->service->login(
                $_POST['email'],
                $_POST['password']
            );

            if ($user) {
                echo "Welcome " . $user['username'];
            } else {
                echo "Invalid credentials";
            }
        }
    }
}