<?php
$userName = isset($_SESSION['user']['name']) ? $_SESSION['user']['name'] : 'کاربر مهمان';
?>

<!-- 👇 لودینگ حرفه‌ای با دایره‌های جهنده -->
<div id="page-loader" style="
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: white;
  z-index: 99999;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: opacity 0.3s ease;
">
  <div class="bouncing-loader">
    <div></div>
    <div></div>
    <div></div>
  </div>
</div>

<header role="banner" style="/* بقیه استایل هدر شما همونه */ 
  width: 100%;
  max-width: 1200px;
  background: rgba(255, 255, 255, 0.25);
  backdrop-filter: blur(15px);
  border-radius: 0 0 20px 20px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 30px;
  box-sizing: border-box;
  font-weight: 600;
  user-select: none;
  font-family: Vazir, sans-serif;
  direction: rtl;
">
  <nav style="display: flex; gap: 20px; align-items: center;">
    <a href="about.php" class="header-link page-link">درباره ما</a>
    <a href="services.php" class="header-link page-link">سرویس های ما</a>
    <a href="profile.php" class="header-link page-link">اطلاعات کاربر</a>
    <a href="logout.php" class="header-link logout-btn">خروج</a>
  </nav>

  <div style="display: flex; align-items: center; gap: 12px; color: #222; font-size: 1.1rem;">
    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png" alt="آیکون کاربر" width="32" height="32" />
    <span><?= htmlspecialchars($userName) ?></span>
  </div>

  <style>
    .header-link {
      color: #222;
      text-decoration: none;
      font-size: 1.1rem;
      padding: 8px 16px;
      border-radius: 10px;
      transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
      user-select: none;
      display: inline-block;
    }
    .header-link:hover,
    .header-link:focus {
      background-color: #007bff;
      color: white;
      outline: none;
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(0,123,255,0.5);
    }
    .logout-btn {
      background-color: #d9534f;
      color: white;
      font-weight: 700;
    }
    .logout-btn:hover {
      background-color: #b52b24;
      transform: scale(1.1);
      box-shadow: 0 5px 15px rgba(217, 83, 79, 0.6);
    }

    /* انیمیشن لودینگ نقطه‌ای */
    .bouncing-loader {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .bouncing-loader > div {
      width: 16px;
      height: 16px;
      margin: 6px;
      background: #007bff;
      border-radius: 50%;
      animation: bounce 0.6s infinite alternate;
    }

    .bouncing-loader > div:nth-child(2) {
      animation-delay: 0.2s;
    }

    .bouncing-loader > div:nth-child(3) {
      animation-delay: 0.4s;
    }

    @keyframes bounce {
      from {
        transform: translateY(0);
      }
      to {
        transform: translateY(-20px);
      }
    }
  </style>
</header>

<!-- جاوااسکریپت فعال‌کننده -->
<script>
  window.addEventListener("load", function () {
    const loader = document.getElementById("page-loader");
    loader.style.opacity = 0;
    setTimeout(() => loader.style.display = "none", 300);
  });

  document.querySelectorAll('.page-link').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const href = this.getAttribute('href');
      const loader = document.getElementById("page-loader");
      loader.style.display = "flex";
      loader.style.opacity = 1;
      setTimeout(() => window.location.href = href, 300);
    });
  });
</script>
