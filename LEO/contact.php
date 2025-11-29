<?php
include 'condb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $message = mysqli_real_escape_string($db, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message, created_at)
            VALUES ('$name', '$email', '$message', NOW())";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('ส่งข้อความเรียบร้อยแล้ว ขอบคุณที่ติดต่อเรา'); window.location='contact.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่'); history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ติดต่อเรา | Bookshop</title>

  <!-- ✅ Bootstrap 5 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ✅ เรียกเมนูหลัก -->
  <link rel="stylesheet" href="menu.css">

  <style>
    body {
      background-color: #f5f7fb;
      font-family: 'Segoe UI', sans-serif;
    }

    .contact-header {
      background: linear-gradient(90deg, #f59e0b, #ef4444, #ec4899);
      color: white;
      text-align: center;
      padding: 80px 20px;
      border-radius: 0 0 40px 40px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .contact-header h1 {
      font-weight: 700;
      margin-bottom: 10px;
    }

    .contact-header p {
      font-size: 1.2rem;
    }

    .contact-section {
      padding: 60px 0;
    }

    .contact-info {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.1);
      padding: 40px;
      transition: all 0.3s;
    }

    .contact-info:hover {
      transform: translateY(-5px);
    }

    .contact-info h4 {
      color: #7c3aed;
      font-weight: bold;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px;
    }

    .btn-send {
      background: linear-gradient(90deg, #7c3aed, #9333ea);
      color: white;
      border-radius: 30px;
      padding: 10px 30px;
      font-size: 1.1rem;
      border: none;
      transition: 0.3s;
    }

    .btn-send:hover {
      background: linear-gradient(90deg, #9333ea, #a855f7);
      transform: translateY(-2px);
    }

    footer {
      text-align: center;
      padding: 20px;
      color: #666;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="contact-header">
  <h1>📞 ติดต่อเรา</h1>
  <p>หากมีข้อสงสัย ปัญหา หรือคำแนะนำ เรายินดีให้บริการคุณ</p>
</section>

<section class="contact-section">
  <div class="container">
    <div class="row g-4">
      <!-- ✅ ข้อมูลการติดต่อ -->
      <div class="col-md-5">
        <div class="contact-info">
          <h4>ข้อมูลการติดต่อ</h4>
          <p class="mt-3"><strong>📍 ที่อยู่:</strong> 123 ถนนหนังสือดี แขวงนักอ่าน เขตปัญญา กรุงเทพฯ 10200</p>
          <p><strong>📞 โทร:</strong> 02-123-4567</p>
          <p><strong>📱 มือถือ:</strong> 081-234-5678</p>
          <p><strong>📧 อีเมล:</strong> contact@bookshop.com</p>
          <p><strong>🕐 เวลาทำการ:</strong> จันทร์ - ศุกร์ 9:00 - 18:00 น.</p>

          <div class="mt-4">
            <h5>ติดตามเรา</h5>
            <a href="#" class="btn btn-outline-primary btn-sm rounded-pill me-2">Facebook</a>
            <a href="#" class="btn btn-outline-danger btn-sm rounded-pill me-2">Instagram</a>
            <a href="#" class="btn btn-outline-success btn-sm rounded-pill">LINE</a>
          </div>
        </div>
      </div>

      <!-- ✅ ฟอร์มติดต่อ -->
      <div class="col-md-7">
        <div class="contact-info">
          <h4>ส่งข้อความถึงเรา</h4>
          <form action="send_contact.php" method="POST" class="mt-3">
            <div class="mb-3">
              <label class="form-label">ชื่อ-นามสกุล</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">อีเมล</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">ข้อความของคุณ</label>
              <textarea name="message" rows="5" class="form-control" required></textarea>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-send">ส่งข้อความ</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<footer>
  <p>© <?=date("Y")?> Bookshop | All rights reserved.</p>
</footer>

</body>
</html>
