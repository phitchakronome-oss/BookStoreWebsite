<?php
include 'condb.php';

// ดึงข้อมูลสินค้าพร้อมชื่อหมวดหมู่
$sql = "SELECT p.*, t.type_name 
        FROM product p 
        LEFT JOIN type t ON p.type_id = t.type_id 
        ORDER BY p.pro_id DESC";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Bookshop</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <style>
    body { background-color: #f9f8ff; font-family: 'Segoe UI', sans-serif; }
    .navbar { background-color: #6f42c1; }
    .navbar-brand, .nav-link { color: white !important; }
    .container { margin-top: 40px; }
    .btn-add { background-color: #6f42c1; color: white; border: none; }
    .btn-add:hover { background-color: #59359c; }
    table thead { background-color: #e8ddff; }
    footer {
      text-align: center;
      margin-top: 30px;
      padding: 15px;
      background-color: #f3edff;
      color: #6f42c1;
      border-top: 2px solid #6f42c1;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📚 Bookshop Admin</a>
    <div class="ml-auto">
      <a href="admin_orders.php" class="btn btn-light btn-sm">ดูคำสั่งซื้อ</a>
      <a href="add_product.php" class="btn btn-add btn-sm">+ เพิ่มสินค้าใหม่</a>
      <a href="form_login.php" class="btn btn-danger btn-sm">ออกจากระบบ</a>
    </div>
  </div>
</nav>

<!-- แสดงรายการสินค้า -->
<div class="container">
  <h2 class="text-center mb-4">📦 จัดการสินค้า</h2>
  <table class="table table-bordered table-hover text-center">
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
      <?php while($row = mysqli_fetch_array($result)){ ?>
      <tr>
        <td><?= $row['pro_id'] ?></td>
        <td><?= $row['pro_name'] ?></td>
        <td><?= $row['type_name'] ?></td>
        <td><?= $row['price'] ?> บาท</td>
        <td>
          <img src="img/<?= $row['image'] ?>" alt="<?= $row['pro_name'] ?>" width="70" height="70" style="object-fit:cover;">
        </td>
        <td>
          <a href="edit_product.php?id=<?= $row['pro_id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
          <a href="delete_product.php?id=<?= $row['pro_id'] ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('คุณต้องการลบสินค้านี้ใช่หรือไม่?');">ลบ</a>
        </td>
      </tr>
      <?php } mysqli_close($db); ?>
    </tbody>
  </table>
</div>

<!-- Footer -->
<footer>
  © <?=date("Y")?> Bookshop Admin | All Rights Reserved.
</footer>

</body>
</html>
