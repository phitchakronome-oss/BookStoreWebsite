<?php
include 'condb.php';

// รับ category และ keyword จาก GET
$current_cat = isset($_GET['cat']) ? $_GET['cat'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;

// SQL พื้นฐาน
$sql = "SELECT product.*, type.type_name 
        FROM product 
        JOIN type ON product.type_id = type.type_id 
        WHERE 1";

// ถ้ามีการกรอง category
if ($current_cat) {
    $cat_safe = mysqli_real_escape_string($db, $current_cat);
    $sql .= " AND type.type_name = '$cat_safe'";
}

// ถ้ามีการค้นหา
if ($search) {
    $search_safe = mysqli_real_escape_string($db, $search);
    $sql .= " AND product.pro_name LIKE '%$search_safe%'";
}

$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bookshop - สินค้า<?= $current_cat ? "ประเภท " . htmlspecialchars($current_cat) : "ทั้งหมด" ?><?= $search ? " | ค้นหา: " . htmlspecialchars($search) : "" ?></title>
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="menu.css">
  <style>
    body { background-color: #f5f7fb; font-family: 'Segoe UI', sans-serif; }
    .card { border: none; border-radius: 18px; overflow: hidden; background: #fff; transition: all 0.3s ease; }
    .card:hover { transform: translateY(-10px); box-shadow: 0 12px 35px rgba(124,58,237,0.25); }
    .card img { height: 260px; object-fit: cover; transition: transform 0.4s ease; cursor: pointer; }
    .card img:hover { transform: scale(1.08); }
    .card-title { font-size: 1.1rem; font-weight: 600; color: #333; }
    .price { font-size: 1.2rem; color: #7c3aed; font-weight: bold; margin: 10px 0; }
    .btn-custom { border-radius: 25px; border: 2px solid #7c3aed; color: #7c3aed; font-weight: 600; padding: 6px 20px; transition: 0.3s; }
    .btn-custom:hover { background: #7c3aed; color: #fff; box-shadow: 0 4px 12px rgba(124,58,237,0.4); }
    .btn-cart { border-radius: 25px; border: 2px solid #ff5252; color: #ff5252; font-weight: 600; padding: 6px 20px; transition: 0.3s; margin-left: 8px; }
    .btn-cart:hover { background: #ff5252; color: #fff; box-shadow: 0 4px 12px rgba(255,82,82,0.4); }
    h2 { margin-bottom: 30px; font-weight: 700; color: #444; }
    .no-products { text-align: center; font-size: 1.25rem; color: #888; margin-top: 50px; }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container mt-5">
  <h2 class="text-center">
    <?= $current_cat ? "สินค้าประเภท: " . htmlspecialchars($current_cat) : "สินค้าทั้งหมด" ?>
    <?= $search ? " | ค้นหา: " . htmlspecialchars($search) : "" ?>
  </h2>

  <div class="row">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
          <div class="card h-100 text-center">
            <a href="sh_product.php?id=<?= $row['pro_id'] ?>">
              <img src="img/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['pro_name']) ?>" class="card-img-top" />
            </a>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['pro_name']) ?></h5>
              <p class="text-muted small">แนว: <?=$row['Storyline']?></p>
              <p class="price"><?= number_format($row['price'], 2) ?> บาท</p>
              <a href="sh_product.php?id=<?= $row['pro_id'] ?>" class="btn btn-custom">รายละเอียด</a>
              <a href="order.php?id=<?= $row['pro_id'] ?>" class="btn btn-cart">🛒 ใส่ตะกร้า</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <p class="no-products">ไม่พบสินค้าที่ค้นหา</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Footer -->
<footer class="text-center text-muted mt-5 mb-3">
  <p>© <?= date('Y') ?> Bookshop | All rights reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php mysqli_close($db); ?>
