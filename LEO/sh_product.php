<?php include 'condb.php';


$where = [];
if (isset($_GET['cat']) && $_GET['cat'] != "") {
    $cat = mysqli_real_escape_string($db, $_GET['cat']);
    $where[] = "category = '$cat'";
}
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($db, $_GET['search']);
    $where[] = "pro_name LIKE '%$search%'";
}

$sql = "SELECT * FROM product";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY pro_id";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>รายละเอียดสินค้า</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="menu.css">
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>


  <style>
    body {
      background: linear-gradient(120deg, #fafafa, #f3f4f6, #fff);
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    .product-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: #1e3a8a;
      margin-bottom: 15px;
    }

    .product-detail {
      font-size: 1.2rem;
      line-height: 1.8;
      color: #374151;
    }

    .product-price {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(90deg, #ef4444, #f59e0b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 15px 0;
    }

    .btn-custom {
      border-radius: 35px;
      border: none;
      background: linear-gradient(90deg, #f59e0b, #ef4444, #ec4899);
      color: #fff;
      padding: 15px 35px;
      transition: all 0.4s ease;
      font-size: 1.3rem;
      font-weight: 700;
      box-shadow: 0 6px 18px rgba(239,68,68,0.4);
    }

    .btn-custom:hover {
      transform: scale(1.08);
      background: linear-gradient(90deg, #ef4444, #ec4899, #8b5cf6);
      box-shadow: 0 8px 25px rgba(139,92,246,0.6);
    }

    .card {
      border: none;
      border-radius: 25px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      padding: 40px;
      background: #fff;
    }

    .product-img {
      border-radius: 20px;
      transition: transform 0.5s ease;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .product-img:hover {
      transform: scale(1.08) rotate(1deg);
    }

    /* Animation Fade In */
    .fade-in {
      animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <?php include 'menu.php' ?>
  
  <div class="container my-5">
    <div class="row justify-content-center">
      <?php
        $ids=$_GET['id'];
        $sql="SELECT * FROM product , type WHERE product.type_id=type.type_id AND product.pro_id='$ids' ";
        $result = mysqli_query($db,$sql);
        $row=mysqli_fetch_array($result);
      ?>
      <div class="col-md-11 fade-in">
        <div class="card">
          <div class="row g-5 align-items-center">
            <!-- รูปสินค้า -->
            <div class="col-md-5 text-center">
              <img src="img/<?=$row['image']?>" width="100%" class="product-img"/>
            </div>

            <!-- รายละเอียดสินค้า -->
            <div class="col-md-7">
              <h1 class="product-title"><?=$row['pro_name']?></h1>
              <p class="text-muted fs-5">รหัสสินค้า: <?=$row['pro_id']?></p>
               <p class="fs-4"><b>แนว:</b> <?=$row['Storyline']?></p>
              <p class="fs-4"><b>ประเภทสินค้า:</b> <?=$row['type_name']?></p>
              <p class="product-detail"><b>รายละเอียด:</b> <?=$row['detail']?></p>
              <p class="product-price">฿ <?=number_format($row['price'],2)?></p>
              <a class="btn btn-custom mt-4" href="order.php?id=<?=$row['pro_id']?>">🛒 เพิ่มลงตะกร้า</a>
            </div>
          </div>
        </div>
      </div>
      <?php mysqli_close($db); ?>
    </div>
  </div>
</body>
</html>
