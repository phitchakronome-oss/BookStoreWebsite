<?php
include 'condb.php';
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ชำระเงิน</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
      font-family: 'Segoe UI', Tahoma, sans-serif;
    }
    .payment-box {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      padding: 40px;
      max-width: 650px;
      margin: auto;
    }
    .qr-code img {
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      width: 400px; /* ✅ QR Code ใหญ่ */
    }
    .btn-success {
      font-size: 1.2rem;
      padding: 12px 40px;
      border-radius: 12px;
    }
    label {
      font-weight: 600;
    }
    /* ✅ ทำให้ช่องอัปโหลดยาวขึ้น */
    .file-input {
      height: 55px;
      font-size: 1rem;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <div class="payment-box">
    <h3 class="text-center text-primary mb-4">📱 สแกน QR Code เพื่อชำระเงิน</h3>

    <div class="qr-code text-center mb-4">
      <img src="img/QR.jpg" alt="QR Code" class="img-fluid">
    </div>

    <form action="finish.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" class="form-control form-control-lg  "  placeholder="ชื่อ-นามสกุล"  required>
        
      <div
       class="mb-3">
  <label class="form-label">อีเมล</label>
  <input type="email" name="email" class="form-control form-control-lg" placeholder="อีเมล" required>
</div>

      <div class="mb-3">
        <label class="form-label">เบอร์โทร</label>
        <input type="tel" name="phone" class="form-control form-control-lg" 
               maxlength="10" pattern="[0-9]{10}" 
               placeholder="เบอร์โทร" required>
        <div class="form-text text-muted">กรอกได้สูงสุด 10 หลัก (เฉพาะตัวเลข)</div>
      </div>
      <div class="mb-3">
        <label class="form-label">ที่อยู่</label>
        <textarea name="address" class="form-control form-control-lg" rows="3" placeholder="ที่อยู่/บ้าน/เลขที่ " required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">อัปโหลดสลิปโอนเงิน</label>
        <input type="file" name="slip" class="form-control file-input" accept="image/*" required>
      </div>
      <div class="text-center">
        <button type="submit" name="submit" class="btn btn-success">✅ ยืนยันการชำระเงิน</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
