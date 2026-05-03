<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entered = $_POST['otp'];
    if ($entered === $_SESSION['otp']) {
        $_SESSION['user'] = [
            'email' => $_SESSION['email'],
            'id' => rand(1000, 9999)
        ];
        unset($_SESSION['otp']);
        header("Location: welcome.php");
        exit;
    } else {
        $error = "کد اشتباه است";
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تایید کد</title>
    <style>
        body { font-family: Vazir, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #eef; }
        form { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 10px #ccc; width: 300px; }
        input, button { width: 100%; margin: 10px 0; padding: 10px; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
<form method="POST">
    <h2>کد تایید را وارد کنید</h2>
    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <input type="text" name="otp" placeholder="کد ۴ رقمی" required maxlength="4" pattern="\d{4}">
    <button type="submit">ورود</button>
</form>
</body>
</html>
