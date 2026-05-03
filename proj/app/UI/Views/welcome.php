<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - MyApp</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a; /* dark background */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e5e7eb;
        }

        .container {
            background: #1e293b;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            text-align: center;
            width: 320px;
        }

        h2 {
            margin-bottom: 10px;
            color: #f1f5f9;
        }

        p {
            color: #94a3b8;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .login {
            background: #3b82f6;
            color: white;
        }

        .signup {
            background: #22c55e;
            color: white;
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        /* subtle glow */
        .container:hover {
            box-shadow: 0 0 25px rgba(59,130,246,0.3);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome to MyApp</h2>
    <p>Login or create an account to continue</p>

    <a class="btn login" href="/proj/public/login.php">Login</a>
    <a class="btn signup" href="/proj/public/signup.php">Sign Up</a>
</div>

</body>
</html>