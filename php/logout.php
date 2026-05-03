<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>خروج</title>
    <meta http-equiv="refresh" content="3;url=index.php" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font/dist/font-face.css" rel="stylesheet" />

    <style>
        body {
            font-family: Vazir, sans-serif;
            background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .logout-card {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 40px 35px;
            max-width: 460px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            text-align: center;
            box-sizing: border-box;
            color: #222;
            user-select: none;
        }
        .logout-card h4 {
            font-size: 2rem;
            margin-bottom: 15px;
            user-select: none;
        }
        .logout-card p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        /* انیمیشن لودینگ سفارشی */
        .loader {
            margin: 0 auto;
            border: 6px solid rgba(0, 123, 255, 0.2);
            border-top: 6px solid #007bff;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg);}
            100% { transform: rotate(360deg);}
        }

        /* ریسپانسیو */
        @media (max-width: 480px) {
            .logout-card {
                padding: 30px 25px;
                max-width: 90vw;
            }
            .logout-card h4 {
                font-size: 1.5rem;
            }
            .logout-card p {
                font-size: 1rem;
            }
            .loader {
                width: 36px;
                height: 36px;
                border-width: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-card" role="alert" aria-live="assertive" aria-atomic="true">
        <h4>🚪 خروج موفق</h4>
        <p>در حال بازگشت به صفحه ورود...</p>
        <div class="loader" aria-hidden="true"></div>
    </div>
</body>
</html>
