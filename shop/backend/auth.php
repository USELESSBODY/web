<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../frontend/admin/login.html");
    exit();
}
?>