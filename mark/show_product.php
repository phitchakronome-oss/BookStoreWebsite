<?php
include 'condb.php';

// รับ category จาก GET
$current_cat = isset($_GET['cat']) ? $_GET['cat'] : null;

// สร้าง SQL query เบื้องต้น
$sql = "SELECT product.*, type.type_name FROM product JOIN type ON product.type_id = type.type_id";

// ถ้ามีการกรอง category ให้เพิ่ม WHERE
if ($current_cat) {
    $cat_safe = mysqli_real_escape_string($db, $current_cat);
    $sql .= " WHERE type.type_name = '$cat_safe'";
}

$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bookshop</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   <link rel="stylesheet" href="style.css"> 
   <link rel="stylesheet" href="menu.css">

  <style>
    body {
      background-color: #f5f7fb;
      font-family: 'Segoe UI', sans-serif;
    }

    /* 🌈 Gradient Hero Section */
   
  </style>
</head>
<body>
<?php include 'menu.php' ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>ยินดีต้อนรับสู่ Bookshop</h1>
    <p>เลือกซื้อหนังสือคุณภาพ ราคาพิเศษ ส่งตรงถึงบ้านคุณ</p>
    <a href="All.php" class="btn btn-hero">เริ่มช้อปเลย</a>
  </div>
</section>

<!-- แสดงสินค้า -->
<div class="container mt-5">
  <h2 class="mb-4 text-center">📚 สินค้าขายดี</h2>
  <div class="row">
    <?php while($row = mysqli_fetch_array($result)){ ?>
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 text-center">
          <!-- ✅ ทำให้คลิกรูปแล้วไปหน้ารายละเอียด -->
          <a href="sh_product.php?id=<?=$row['pro_id']?>">
            <img src="img/<?=$row['image']?>" alt="<?=$row['pro_name']?>" class="card-img-top">
          </a>
          <div class="card-body">
            <h5 class="card-title"><?=$row['pro_name']?></h5>
            <p class="text-muted small">รหัส: <?=$row['pro_id']?></p>
            <p class="price"><?=$row['price']?> บาท</p>
            <a href="sh_product.php?id=<?=$row['pro_id']?>" class="btn btn-custom">รายละเอียด</a>
            <a href="order.php?id=<?=$row['pro_id']?>" class="btn btn-cart">🛒 ใส่ตะกร้า</a>
          </div>
        </div>
      </div>
    <?php } mysqli_close($db); ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <p>© <?=date("Y")?> Bookshop | All rights reserved.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
