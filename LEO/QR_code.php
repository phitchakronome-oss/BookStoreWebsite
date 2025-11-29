<?php
include 'condb.php';
session_start();

// ✅ รับค่า order_id จาก URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>💳 ชำระเงิน | Book Shape</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
      font-family: 'Prompt', 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    .payment-section {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: calc(100vh - 80px);
      padding: 60px 20px;
      margin-top: 90px;
    }

    .payment-box {
      background: #fff;
      border-radius: 25px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      padding: 60px 80px;
      max-width: 900px;
      width: 100%;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h3 {
      font-weight: 700;
      color: #2563eb;
      text-align: center;
      margin-bottom: 35px;
    }

    .btn-back {
      display: inline-block;
      background: linear-gradient(135deg, #93c5fd, #3b82f6);
      color: white !important;
      font-weight: 600;
      border: none;
      padding: 10px 25px;
      border-radius: 12px;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(59,130,246,0.3);
      transition: all 0.3s ease;
    }

    .btn-back:hover {
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(37,99,235,0.4);
    }

    .qr-code {
      text-align: center;
      margin-bottom: 40px;
    }

    .qr-code img {
      width: 420px;
      max-width: 100%;
      border-radius: 20px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.15);
      transition: transform 0.3s;
    }

    .qr-code img:hover {
      transform: scale(1.05);
    }

    .form-label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      font-weight: 600;
      color: #374151;
    }

    .form-control {
      border-radius: 14px;
      font-size: 1.1rem;
      padding: 14px 18px;
      border: 1.8px solid #d1d5db;
      transition: all 0.2s;
      width: 100%;
    }

    .form-control:focus {
      border-color: #60a5fa;
      box-shadow: 0 0 0 0.25rem rgba(96,165,250,0.25);
    }

    textarea.form-control {
      resize: none;
      height: 130px;
    }

    .btn-success {
      font-size: 1.2rem;
      padding: 14px 50px;
      border-radius: 14px;
      background: linear-gradient(135deg, #22c55e, #16a34a);
      border: none;
      box-shadow: 0 6px 20px rgba(34,197,94,0.4);
      transition: all 0.3s;
    }

    .btn-success:hover {
      transform: translateY(-3px);
      background: linear-gradient(135deg, #16a34a, #15803d);
      box-shadow: 0 8px 24px rgba(34,197,94,0.5);
    }

    .file-input {
      height: 60px;
      font-size: 1rem;
      cursor: pointer;
    }

    footer {
      text-align: center;
      color: #6b7280;
      margin-top: 40px;
      font-size: 0.95rem;
    }

    @media (max-width: 768px) {
      .payment-box {
        padding: 40px 30px;
      }
      .qr-code img {
        width: 300px;
      }
    }
  </style>
</head>
<body>

  <section class="payment-section">
    <div class="payment-box">
      <a href="cart.php" class="btn-back mb-3">⬅ กลับไปยังตะกร้า</a>

      <h3>📱 สแกน QR Code เพื่อชำระเงิน</h3>

      <div class="qr-code">
        <img src="img/QR.jpg" alt="QR Code" class="img-fluid">
      </div>

      <!-- ✅ เพิ่มส่ง order_id ไปยัง finish.php -->
      <form action="finish.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order_id) ?>">

        <div class="mb-3">
          <label class="form-label">ชื่อ-นามสกุล</label>
          <input type="text" name="fullname" class="form-control" placeholder="กรอกชื่อ-นามสกุล" required>
        </div>

        <div class="mb-3">
          <label class="form-label">อีเมล</label>
          <input type="email" name="email" class="form-control" placeholder="Gmail" required>
        </div>

        <div class="mb-3">
          <label class="form-label">เบอร์โทร</label>
          <input type="tel" name="phone" class="form-control" maxlength="10" pattern="[0-9]{10}" placeholder="กรอกเบอร์โทร" required>
        </div>

        <div class="mb-3">
          <label class="form-label">ที่อยู่</label>
          <textarea name="address" class="form-control" placeholder="บ้านเลขที่ / ถนน / แขวง / เขต / จังหวัด" required></textarea>
        </div>

        <div class="mb-4">
          <label class="form-label">อัปโหลดสลิปโอนเงิน</label>
          <input type="file" name="slip" class="form-control file-input" accept="image/*" required>
        </div>
        <br>

        <div class="text-center">
          <button type="submit" name="submit" class="btn btn-success">
            ✅ ยืนยันการชำระเงิน
          </button>
        </div>
      </form>

      <footer>© 2025 Book Shape | ขอบคุณที่ใช้บริการ 💙</footer>
    </div>
  </section>

</body>
</html>
