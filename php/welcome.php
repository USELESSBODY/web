<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
$name = $_SESSION['user']['name'];
$id = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>خوش آمدید</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font/dist/font-face.css" rel="stylesheet" />
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      font-family: Vazir, sans-serif;
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
      background-size: cover;
      padding: 0 20px;
      box-sizing: border-box;
    }

    main {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      gap: 60px;
      flex-wrap: wrap;
      padding-top: 50px;
    }

    .card {
      background: rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(18px);
      border-radius: 25px;
      padding: 40px 35px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 12px 40px rgba(0,0,0,0.2);
      box-sizing: border-box;
      animation: fadeInUp 0.8s ease forwards;
      color: #1a1a1a;
      font-weight: 600;
    }

    .welcome-card h2 {
      font-size: 2rem;
      margin-bottom: 10px;
      color: #0056b3;
      text-shadow: 0 1px 3px rgba(0, 86, 179, 0.4);
      user-select: none;
    }

    .emoji {
      font-size: 4rem;
      margin-bottom: 20px;
      animation: bounce 2s infinite;
      user-select: none;
    }

    .welcome-card p {
      font-size: 1.1rem;
      margin: 12px 0;
      color: #333;
      line-height: 1.7;
    }

    .btn-logout {
      margin-top: 25px;
      background: linear-gradient(135deg, #d9534f, #b52b24);
      color: white;
      padding: 12px 28px;
      border-radius: 15px;
      text-decoration: none;
      font-size: 1.1rem;
      box-shadow: 0 8px 20px rgba(181, 43, 36, 0.6);
      transition: background 0.3s ease, transform 0.3s ease;
      font-weight: bold;
      display: inline-block;
    }

    .btn-logout:hover {
      background: linear-gradient(135deg, #b52b24, #7a1814);
      transform: scale(1.05);
      cursor: pointer;
    }

    .info-card h3 {
      font-size: 1.8rem;
      margin-bottom: 15px;
      color: #006400;
    }

    .info-card p {
      font-size: 1.1rem;
      color: #222;
      line-height: 1.8;
    }

    /* Animations */
    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10%); }
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 900px) {
      main {
        flex-direction: column;
        gap: 30px;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main role="main">
  <!-- Welcome Card - سمت راست -->
  <div class="card welcome-card" tabindex="0">
    <div class="emoji" aria-hidden="true">🎉</div>
    <h2>سلام <?= htmlspecialchars($name) ?> جان! خوش آمدی 😊</h2>
    <p>شناسه کاربری شما: <strong><?= $id ?></strong></p>
    <p>خیلی خوشحالیم که اینجا هستی. امیدواریم از کار با سایت لذت ببری!</p>
    <a href="logout.php" class="btn-logout" role="button">خروج</a>
  </div>

  <!-- Info Card - سمت چپ -->
  <div class="card info-card">
    <h3>درباره سایت</h3>
    <p>
      این سایت برای ارائه خدمات آنلاین طراحی شده و هدف آن آسان‌سازی فرآیندها برای کاربران است.
    </p>
    <p>
      تیم ما تلاش می‌کند محیطی کاربرپسند، امن و سریع ارائه دهد.
      اگر نظری داشتید خوشحال می‌شویم بشنویم!
    </p>
  </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
