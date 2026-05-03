<footer role="contentinfo" aria-label="پاورقی سایت"
  style="
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 20px 20px 0 0;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    font-family: Vazir, sans-serif;
    color: #222;
    padding: 30px 25px;
    box-sizing: border-box;
  ">
  <div style="
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    row-gap: 20px;
  ">
    <!-- اطلاعات تماس -->
    <div style="flex: 1 1 300px;">
      <h4 style="margin-bottom: 10px; font-size: 1.2rem;">تماس با ما</h4>
      <p style="margin: 6px 0;">📍 آدرس: تهران، خیابان مثال، کوچه اول، پلاک ۱۲</p>
      <p style="margin: 6px 0;">📞 تلفن: ۰۲۱-۱۲۳۴۵۶۷۸</p>
      <p style="margin: 6px 0;">📧 ایمیل: <a href="mailto:info@example.com" style="color: #007bff; text-decoration: none;">info@example.com</a></p>
    </div>

    <!-- لینک‌های اضافی یا لوگو -->
    <div style="flex: 1 1 200px; text-align: right;">
      <h4 style="margin-bottom: 10px; font-size: 1.2rem;">لینک‌های مفید</h4>
      <ul style="list-style: none; padding: 0; margin: 0;">
        <li><a href="#" style="color: #222; text-decoration: none;">درباره ما</a></li>
        <li><a href="#" style="color: #222; text-decoration: none;">سوالات متداول</a></li>
        <li><a href="#" style="color: #222; text-decoration: none;">قوانین سایت</a></li>
      </ul>
    </div>
  </div>

  <!-- کپی‌رایت -->
  <div style="
    text-align: center;
    margin-top: 25px;
    border-top: 1px solid rgba(0,0,0,0.1);
    padding-top: 15px;
    font-size: 0.9rem;
    color: #444;
  ">
    © <?= date('Y') ?> تمامی حقوق برای شما محفوظ است.
  </div>

  <style>
    @media (max-width: 600px) {
      footer div[role="contentinfo"] {
        flex-direction: column !important;
        align-items: flex-start !important;
      }
      footer div[role="contentinfo"] > div {
        width: 100% !important;
      }
    }
  </style>
</footer>
