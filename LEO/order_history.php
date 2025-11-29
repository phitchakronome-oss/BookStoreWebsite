<?php 
session_start(); 
include 'condb.php'; 

// ✅ ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
if (!isset($_SESSION['email'])) {
    echo "<script>
            alert('กรุณาเข้าสู่ระบบก่อนดูประวัติการสั่งซื้อ');
            window.location.href = 'form_login.php';
          </script>";
    exit();
}

$user_email = $_SESSION['email'];

// ✅ ดึงข้อมูลคำสั่งซื้อเฉพาะของผู้ใช้คนนี้
$sql = "SELECT * FROM orders WHERE email = '$user_email' ORDER BY created_at DESC";
$result = mysqli_query($db, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ประวัติการสั่งซื้อ | Bookshop</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body {
  background-color: #f8f9fa;
  font-family: "Prompt", sans-serif;
}

h2 {
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 30px;
}

.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  margin-bottom: 25px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}

.card-header {
  background: linear-gradient(90deg, #28a745, #20c997);
  color: #fff;
  font-weight: 500;
  font-size: 18px;
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
}

.card-body p {
  margin-bottom: 8px;
  color: #333;
}

img.rounded.shadow-sm {
  border: 1px solid #ddd;
  padding: 4px;
  background-color: #fff;
}

.btn-back {
  display: inline-block;
  background-color: #6c757d;
  color: white;
  padding: 10px 20px;
  border-radius: 30px;
  text-decoration: none;
  transition: background-color 0.3s, transform 0.2s;
}

.btn-back:hover {
  background-color: #5a6268;
  transform: translateY(-2px);
}

.btn-detail {
  background-color: #007bff;
  color: #fff;
  padding: 8px 20px;
  border-radius: 20px;
  text-decoration: none;
  transition: background-color 0.3s, transform 0.2s;
}

.btn-detail:hover {
  background-color: #0056b3;
  transform: translateY(-2px);
}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <br><br>
    <h2 class="text-center">🧾 ประวัติการสั่งซื้อของคุณ</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <div class="card-header">
                    รหัสคำสั่งซื้อ #<?= $order['order_id'] ?>
                </div>
                <div class="card-body">
                    <p><strong>ชื่อผู้สั่ง:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                    <p><strong>อีเมล:</strong> <?= htmlspecialchars($order['email']) ?></p>
                    <p><strong>ที่อยู่จัดส่ง:</strong><br><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                    <p><strong>วันที่สั่งซื้อ:</strong> <?= date("d/m/Y H:i", strtotime($order['created_at'])) ?></p>

                    <?php if (!empty($order['slip'])): ?>
                        <p><strong>หลักฐานการชำระเงิน:</strong></p>
                        <img src="slip/<?= htmlspecialchars($order['slip']) ?>" alt="slip" width="220" class="rounded shadow-sm">
                    <?php else: ?>
                        <p class="text-muted fst-italic">ยังไม่มีการอัปโหลดสลิป</p>
                    <?php endif; ?>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center shadow-sm rounded-3">
            คุณยังไม่มีประวัติการสั่งซื้อ 📚
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="show_product.php" class="btn-back">⬅ กลับหน้าหลัก</a>
    </div>
</div>

</body>
</html>
