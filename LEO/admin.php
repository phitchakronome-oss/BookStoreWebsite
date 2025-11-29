<?php 
session_start(); 
if (!isset($_SESSION['fullname'])) {
    header("Location: form_login.php");
    exit();
}
include 'condb.php';

// ✅ ตรวจสอบการลบสินค้า
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query_img = mysqli_query($db, "SELECT image FROM product WHERE pro_id = $id");
    $row_img = mysqli_fetch_assoc($query_img);
    if (!empty($row_img['image']) && file_exists("img/" . $row_img['image'])) {
        unlink("img/" . $row_img['image']);
    }
    mysqli_query($db, "DELETE FROM product WHERE pro_id = $id");
    echo "<script>alert('ลบสินค้าสำเร็จแล้ว!'); window.location.href='admin.php';</script>";
    exit();
}

$sql = "SELECT p.*, t.type_name 
        FROM product p 
        LEFT JOIN type t ON p.type_id = t.type_id 
        ORDER BY p.pro_id DESC";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard | Bookshop</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" />
<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f5ff;
  }
  /* 🌈 Navbar */
  .navbar {
    background: linear-gradient(90deg, #6a11cb, #2575fc);
    box-shadow: 0 3px 15px rgba(0,0,0,0.2);
  }
  .navbar-brand, .nav-link {
    color: #fff !important;
    font-weight: 600;
  }
  /* Hero Header */
  .hero {
    position: relative;
    background: url('https://cdn.pixabay.com/photo/2016/11/29/05/08/blur-1867768_1280.jpg') center/cover no-repeat;
    height: 280px;
    border-radius: 0 0 40px 40px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  }
  .hero::after {
    content:"";
    position:absolute; inset:0;
    background: linear-gradient(180deg, rgba(106,17,203,0.6), rgba(37,117,252,0.7));
  }
  .hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    text-align: center;
    top: 50%;
    transform: translateY(-50%);
  }
  .hero-content h1 {
    font-weight: 700;
    font-size: 2.2rem;
  }
  .hero-content p {
    font-size: 1.1rem;
    opacity: 0.9;
  }
  /* Cards */
  .stats {
    margin-top: -70px;
  }
  .stat-card {
    border-radius: 20px;
    padding: 25px;
    color: white;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    font-weight: 600;
    transition: 0.3s;
  }
  .stat-card:hover {
    transform: translateY(-6px);
  }
  .stat1 { background: linear-gradient(135deg,#7c3aed,#9333ea); }
  .stat2 { background: linear-gradient(135deg,#2575fc,#6a11cb); }
  .stat3 { background: linear-gradient(135deg,#5f72be,#9b23ea); }
  /* Table */
  .table-container {
    margin-top: 40px;
    background: rgba(255,255,255,0.9);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }
  thead {
    background: linear-gradient(90deg,#6a11cb,#2575fc);
    color: #fff;
  }
  thead th {
    border: none;
    font-weight: 600;
    text-align: center;
  }
  tbody td {
    text-align: center;
    vertical-align: middle;
  }
  tbody tr:hover {
    background: #f1f3ff;
  }
  table img {
    border-radius: 10px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    object-fit: cover;
  }
  /* 🌟 Buttons */
  .btn-add {
    background: linear-gradient(90deg,#2575fc,#6a11cb);
    color: white;
    border-radius: 25px;
    font-weight: 600;
    padding: 6px 18px;
    border: none;
    transition: 0.3s;
  }
  .btn-add:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(106,17,203,0.4);
  }
  .btn-warning {
    background: linear-gradient(90deg,#6a11cb,#9333ea);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 25px;
    padding: 6px 16px;
    transition: 0.3s;
  }
  .btn-warning:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(147,51,234,0.4);
  }
  .btn-danger {
    background: linear-gradient(90deg,#ff416c,#ff4b2b);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 25px;
    padding: 6px 16px;
    transition: 0.3s;
  }
  .btn-danger:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(255,65,108,0.4);
  }
  /* Footer */
  footer {
    text-align: center;
    margin-top: 50px;
    padding: 20px;
    background: linear-gradient(90deg,#6a11cb,#2575fc);
    color: #fff;
    border-radius: 20px 20px 0 0;
    font-weight: 600;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📚 Bookshop Admin</a>
    <div class="ml-auto d-flex align-items-center">
      <a href="admin_orders.php" class="btn btn-light btn-sm mr-2">คำสั่งซื้อ</a>
      <a href="add_product.php" class="btn btn-add btn-sm mr-2">+ เพิ่มสินค้าใหม่</a>
      <a href="admim_report.php" class="btn btn-add btn-sm mr-2"> รายงาน</a>
      <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
          👋 <?= htmlspecialchars($_SESSION['fullname']) ?>
        </button>
        <div class="dropdown-menu dropdown-menu-right">
          <a class="dropdown-item text-danger" href="logout.php" onclick="return confirm('คุณต้องการออกจากระบบใช่หรือไม่?');">ออกจากระบบ</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <div class="hero-content">
    <h1>Welcome to Bookshop Admin Dashboard</h1>
    <p>จัดการสินค้าและคำสั่งซื้อได้อย่างง่ายดาย</p>
  </div>
</div>

<!-- Stats -->
<div class="container stats">
  <div class="row text-center">
    <div class="col-md-4 mb-4">
      <div class="stat-card stat1">
        📚 สินค้าทั้งหมด<br>
        <h3>
          <?php 
            $q = mysqli_query($db,"SELECT COUNT(*) AS c FROM product");
            echo mysqli_fetch_assoc($q)['c'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="stat-card stat2">
        🛒 คำสั่งซื้อ<br>
        <h3>
          <?php 
            $q = mysqli_query($db,"SELECT COUNT(*) AS c FROM orders");
            echo mysqli_fetch_assoc($q)['c'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="stat-card stat3">
        👥 ผู้ใช้งาน<br>
        <h3>
          <?php 
            $q = mysqli_query($db,"SELECT COUNT(*) AS c FROM users");
            echo mysqli_fetch_assoc($q)['c'];
          ?>
        </h3>
      </div>
    </div>
  </div>
</div>

<!-- Table -->
<div class="container table-container">
  <h3 class="text-center text-primary mb-4">📦 จัดการสินค้า</h3>
  <div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>รหัสสินค้า</th>
          <th>ชื่อสินค้า</th>
          <th>หมวดหมู่</th>
          <th>ราคา</th>
          <th>รูปภาพ</th>
          <th>การจัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_array($result)): ?>
        <tr>
          <td><?= htmlspecialchars($row['pro_id']) ?></td>
          <td><?= htmlspecialchars($row['pro_name']) ?></td>
          <td><?= htmlspecialchars($row['type_name']) ?></td>
          <td><?= number_format($row['price'], 2) ?> บาท</td>
          <td><img src="img/<?= htmlspecialchars($row['image']) ?>" alt="" width="70" height="70"></td>
          <td>
            <a href="edit_product.php?id=<?= htmlspecialchars($row['pro_id']) ?>" class="btn btn-warning btn-sm">แก้ไข</a>
            <a href="admin.php?delete=<?= htmlspecialchars($row['pro_id']) ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('คุณต้องการลบสินค้านี้ใช่หรือไม่?');">ลบ</a>
          </td>
        </tr>
        <?php endwhile; mysqli_close($db); ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Footer -->
<footer>
  © <?= date("Y") ?> Bookshop Admin | Designed with ❤️ for Book Lovers
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
