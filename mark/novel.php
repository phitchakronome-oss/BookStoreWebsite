<?php include 'condb.php' ?>

<?php
$where = "";
if (isset($_GET['cat'])) {
    $cat = mysqli_real_escape_string($db, $_GET['cat']);
    $where = "WHERE category = '$cat'";
}
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($db, $_GET['search']);
    $where = "WHERE pro_name LIKE '%$search%'";
}

$sql = "SELECT * FROM product $where ORDER BY pro_id";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bookshop</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css"> 
  <style>
    body {
      background-color: #f5f7fb;
      font-family: 'Segoe UI', sans-serif;
    }

    /* 🛒 ปุ่ม */
    .hero::after {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.55);
}
.hero-content {
  position: relative;
  z-index: 2;
  max-width: 700px;
}
.hero h1 {
  font-size: 3rem;
  font-weight: 700;
  margin-bottom: 20px;
}
.hero p {
  font-size: 1.25rem;
  margin-bottom: 30px;
}
.btn-hero {
  border-radius: 30px;
  padding: 12px 30px;
  font-size: 1.1rem;
  font-weight: 600;
  background: linear-gradient(90deg, #7c3aed, #9333ea, #a855f7);
  color: white;
  transition: all 0.3s;
  border: none;
}
.btn-hero:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(124,58,237,0.4);
}

/* 🌟 Card สินค้า */
.card {
  border: none;
  border-radius: 18px;
  overflow: hidden;
  background: #fff;
  transition: all 0.3s ease;
}
.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 35px rgba(124,58,237,0.25);
}
.card img {
  height: 260px;
  object-fit: cover;
  transition: transform 0.4s ease;
  cursor: pointer;
}
.card img:hover {
  transform: scale(1.08);
}
.card-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #333;
}
.price {
  font-size: 1.2rem;
  color: #7c3aed;
  font-weight: bold;
  margin: 10px 0;
}

/* ปุ่มสินค้า */
.btn-custom {
  border-radius: 25px;
  border: 2px solid #7c3aed;
  color: #7c3aed;
  font-weight: 600;
  padding: 6px 20px;
  transition: 0.3s;
}
.btn-custom:hover {
  background: #7c3aed;
  color: #fff;
  box-shadow: 0 4px 12px rgba(124,58,237,0.4);
}
.btn-cart {
  border-radius: 25px;
  border: 2px solid #ff5252;
  color: #ff5252;
  font-weight: 600;
  padding: 6px 20px;
  transition: 0.3s;
  margin-left: 8px;
}
.btn-cart:hover {
  background: #ff5252;
  color: #fff;
  box-shadow: 0 4px 12px rgba(255,82,82,0.4);
}

/* Footer */
footer {
  background: #111;
  color: #aaa;
  text-align: center;
  padding: 20px;
  margin-top: 50px;
}
footer p {
  margin: 0;
  font-size: 0.9rem;
}
  </style>
</head>
<body>
<?php include 'menu.php' ?> 

<div class="container mt-5">
  <h2 class="mb-4 text-center"> สินค้าทั้งหมด</h2>
  <div class="row">
    <?php while($row = mysqli_fetch_array($result)){ ?>
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 text-center">
          <!-- ✅ คลิกรูปไปหน้ารายละเอียด -->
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
