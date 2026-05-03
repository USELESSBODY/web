<?php
session_start();

// بررسی رمز قوی
function isStrongPassword($password) {
    return preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password);
}

$error = '';

// مرحله اول: بررسی نام، ایمیل و رمز
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_SESSION['otp_pending'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        $error = "تمام فیلدها باید پر شوند.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "ایمیل معتبر وارد کنید.";
    } elseif (!isStrongPassword($password)) {
        $error = "رمز عبور باید حداقل ۸ کاراکتر و شامل عدد و حرف باشد.";
    } else {
        // ذخیره موقت اطلاعات کاربر و فعال کردن حالت otp_pending
        $_SESSION['temp_user'] = ['name' => $name, 'email' => $email];
        $_SESSION['otp_pending'] = true;
        // در این نسخه کد OTP ثابت است
        $_SESSION['otp'] = '123456';
    }
}

// مرحله دوم: بررسی OTP
if (isset($_POST['otp']) && isset($_SESSION['otp_pending'])) {
    $enteredOtp = trim($_POST['otp']);

    if ($enteredOtp === $_SESSION['otp']) {
        $userId = rand(1000, 9999);
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $_SESSION['temp_user']['name'],
            'email' => $_SESSION['temp_user']['email']
        ];

        // پاک‌سازی سشن‌های موقت
        unset($_SESSION['otp'], $_SESSION['temp_user'], $_SESSION['otp_pending']);

        header("Location: welcome.php");
        exit;
    } else {
        $error = "کد تأیید نادرست است.";
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>ورود کاربر</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font/dist/font-face.css" rel="stylesheet" />
  <style>
    body {
      font-family: Vazir, sans-serif;
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 15px;
      position: relative;
      overflow: hidden;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 30px 35px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
      text-align: center;
      box-sizing: border-box;
      position: relative;
      z-index: 10;
    }

    .login-box h2 {
      margin-bottom: 10px;
      font-size: 2.2rem;
      color: #222;
    }

    .emoji {
      font-size: 3rem;
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="number"] {
      width: 100%;
      padding: 14px 20px;
      margin: 12px 0;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.8);
      font-size: 1.1rem;
      box-sizing: border-box;
      text-align: center;
      outline-offset: 3px;
      transition: outline-color 0.25s ease;
    }

    input:focus {
      outline: 3px solid #2a72d7;
    }

    button {
      background-color: #2a72d7;
      border: none;
      padding: 14px 25px;
      border-radius: 12px;
      color: white;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100%;
      margin-top: 15px;
      box-shadow: 0 5px 15px rgba(42, 114, 215, 0.4);
    }

    button:hover {
      background-color: #1c4f9c;
    }

    .error-msg {
      color: #d9534f;
      font-weight: 700;
      margin-bottom: 10px;
      user-select: none;
    }

    /* ساعت دایره ای */
    #clock {
      position: fixed;
      top: 15px;
      left: 15px;
      width: 100px;
      height: 100px;
      border: 6px solid #2a72d7;
      border-radius: 50%;
      background: rgba(255,255,255,0.85);
      box-shadow: 0 0 15px rgba(42, 114, 215, 0.6);
      z-index: 20;
    }

    #clock .hand {
      position: absolute;
      background: #2a72d7;
      top: 50%;
      left: 50%;
      transform-origin: bottom center;
      transform: translateX(-50%) translateY(-100%);
      border-radius: 4px;
      transition: transform 0.5s cubic-bezier(0.4, 2.3, 0.3, 1);
    }
    #clock .hour {
      width: 6px;
      height: 30px;
      z-index: 3;
    }
    #clock .minute {
      width: 4px;
      height: 40px;
      z-index: 2;
    }
    #clock .second {
      width: 2px;
      height: 45px;
      background: #d9534f;
      z-index: 1;
    }

    /* تقویم دایره‌ای - اضافه شده */
    #calendar {
      position: fixed;
      top: 130px; /* زیر ساعت */
      left: 15px;
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.85);
      border: 6px solid #2a72d7;
      border-radius: 50%;
      box-shadow: 0 0 15px rgba(42, 114, 215, 0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      user-select: none;
      opacity: 0;
      animation: fadeIn 1.5s ease forwards 0.5s;
      z-index: 20;
      font-family: Vazir, sans-serif;
      color: #2a72d7;
    }

    #calendarDate {
      text-align: center;
    }

    #day {
      font-size: 3rem;
      font-weight: 700;
      line-height: 1;
    }

    #month {
      font-size: 1.2rem;
      font-weight: 600;
      margin-top: 4px;
      text-transform: capitalize;
    }

    /* انیمیشن محو شدن */
    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }

    /* لودینگ */
    #loadingOverlay {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.3);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 100;
    }
    #loadingOverlay.active {
      display: flex;
    }

    .loader {
      width: 60px;
      height: 60px;
      border: 8px solid #eee;
      border-top: 8px solid #2a72d7;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      box-shadow: 0 0 10px #2a72d7;
    }

    @keyframes spin {
      0% { transform: rotate(0deg);}
      100% { transform: rotate(360deg);}
    }

    /* ریسپانسیو */
    @media (max-width: 400px) {
      .login-box {
        padding: 25px 20px;
        max-width: 90vw;
      }
      .login-box h2 {
        font-size: 1.8rem;
      }
      .emoji {
        font-size: 2.5rem;
        margin-bottom: 15px;
      }
      input {
        font-size: 1rem;
        padding: 12px 15px;
      }
      button {
        font-size: 1rem;
        padding: 12px 20px;
      }
      #clock {
        width: 70px;
        height: 70px;
        border-width: 4px;
      }
      #calendar {
        width: 70px;
        height: 70px;
        border-width: 4px;
        top: 100px;
        font-size: 0.8rem;
      }
      #day {
        font-size: 2rem;
      }
      #month {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<div id="clock">
  <div class="hand hour" id="hourHand"></div>
  <div class="hand minute" id="minuteHand"></div>
  <div class="hand second" id="secondHand"></div>
</div>

<!-- اضافه شده: تقویم دایره‌ای -->
<div id="calendar">
  <div id="calendarDate">
    <div id="day"></div>
    <div id="month"></div>
  </div>
</div>

<div id="loadingOverlay">
  <div class="loader"></div>
</div>

<?php if (!isset($_SESSION['otp_pending'])): ?>
  <!-- مرحله اول: ورود کاربر -->
  <form id="loginForm" class="login-box" method="post" autocomplete="off" onsubmit="showLoading()">
    <h2>ورود</h2>
    <div class="emoji">🔐</div>
    <?php if ($error): ?>
      <div class="error-msg"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <input type="text" name="name" placeholder="نام کاربری" required autocomplete="username" />
    <input type="email" name="email" placeholder="ایمیل" required autocomplete="email" />
    <input type="password" name="password" placeholder="رمز عبور (حداقل ۸ کاراکتر، شامل عدد و حرف)" required autocomplete="current-password" />
    <button type="submit">مرحله بعد</button>
  </form>
<?php else: ?>
  <!-- مرحله دوم: تأیید کد OTP -->
  <form id="otpForm" class="login-box" method="post" onsubmit="showLoading()">
    <h2>تأیید دو مرحله‌ای</h2>
    <div class="emoji">📲</div>
    <?php if ($error): ?>
      <div class="error-msg"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <input type="number" name="otp" placeholder="کد ۶ رقمی ارسال‌شده" required pattern="\d{6}" />
    <button type="submit">ورود نهایی</button>
  </form>
<?php endif; ?>

<script>
  // ساعت دایره ای - بروز رسانی هر ثانیه
  function updateClock() {
    const now = new Date();
    const seconds = now.getSeconds();
    const minutes = now.getMinutes();
    const hours = now.getHours() % 12;

    const secondDeg = seconds * 6; // 360/60
    const minuteDeg = minutes * 6 + seconds * 0.1;
    const hourDeg = hours * 30 + minutes * 0.5;

    document.getElementById('secondHand').style.transform = `translateX(-50%) translateY(-100%) rotate(${secondDeg}deg)`;
    document.getElementById('minuteHand').style.transform = `translateX(-50%) translateY(-100%) rotate(${minuteDeg}deg)`;
    document.getElementById('hourHand').style.transform = `translateX(-50%) translateY(-100%) rotate(${hourDeg}deg)`;
  }
  setInterval(updateClock, 1000);
  updateClock();

  // نمایش لودینگ هنگام ارسال فرم
  function showLoading() {
    document.getElementById('loadingOverlay').classList.add('active');
  }

  // اضافه شده: نمایش تاریخ در تقویم دایره‌ای
  const persianMonths = [
    "ژانویه", "فوریه", "مارس", "آوریل", "مه", "ژوئن",
    "جولای", "آگوست", "سپتامبر", "اکتبر", "نوامبر", "دسامبر"
  ];

  function updateCalendar() {
    const now = new Date();
    const day = now.getDate();
    const monthName = persianMonths[now.getMonth()];

    document.getElementById('day').textContent = day;
    document.getElementById('month').textContent = monthName;
  }

  updateCalendar();
</script>

</body>
</html>
