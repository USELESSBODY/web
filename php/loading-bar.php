<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>صفحه خوش آمدید</title>
<style>
  /* نوار بارگذاری باریک بالا */
  #loading-bar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #4facfe, #00f2fe);
    animation: loading 2s linear infinite;
    z-index: 10000;
  }

  @keyframes loading {
    0% { background-position: 0% 50%; }
    100% { background-position: 100% 50%; }
  }
</style>
<script>
  // وقتی صفحه کاملا بارگذاری شد، نوار لودینگ رو حذف می‌کنیم
  window.addEventListener('load', () => {
    const loader = document.getElementById('loading-bar');
    if(loader) {
      loader.style.opacity = '0';
      setTimeout(() => loader.remove(), 500);
    }
  });
</script>
</head>
<body>

<div id="loading-bar"></div>

<!-- محتوای صفحه -->
<h1>سلام! این صفحه لود شده.</h1>
<p>اینجا محتوای صفحه است.</p>

</body>
</html>
