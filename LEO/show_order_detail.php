<?php
session_start();
include 'condb.php';

if (!isset($_GET['order_id'])) {
    echo "<script>alert('ไม่พบคำสั่งซื้อ');window.location='show_product.php';</script>";
    exit();
}

$order_id = $_GET['order_id'];

// ดึงข้อมูลคำสั่งซื้อ
$sql = "SELECT * FROM orders WHERE order_id='$order_id'";
$result = mysqli_query($db, $sql);
$order = mysqli_fetch_assoc($result);

// ดึงรายละเอียดคำสั่งซื้อพร้อมข้อมูลหนังสือ
$sql_detail = "SELECT d.*, p.pro_name, p.Storyline, p.detail, p.price 
               FROM order_details d
               JOIN product p ON d.pro_id = p.pro_id
               WHERE d.order_id='$order_id'";
$result_detail = mysqli_query($db, $sql_detail);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายละเอียดคำสั่งซื้อ #<?=$order_id?></title>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #f8f9fa;
  }
  .container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
    padding: 30px;
  }
  h3 {
    color: #0d6efd;
    font-weight: bold;
    margin-bottom: 20px;
  }
  .order-info p {
    margin: 5px 0;
    font-size: 16px;
  }
  table {
    margin-top: 20px;
  }
  td.text-start {
    text-align: left !important;
  }
</style>
</head>
<body>
<div class="container mt-5">
  <h3>รายละเอียดคำสั่งซื้อ #<?=$order_id?></h3>

  <div class="order-info">
    <p><strong>ชื่อลูกค้า:</strong> <?=$order['fullname']?></p>
    <p><strong>อีเมล:</strong> <?=$order['email']?></p>
    <p><strong>เบอร์โทร:</strong> <?=$order['phone']?></p>
    <p><strong>ที่อยู่:</strong> <?=$order['address']?></p>
    <p><strong>วันที่สั่งซื้อ:</strong> <?=$order['created_at']?></p>
  </div>

  <table class="table table-bordered text-center align-middle">
    <thead class="table-primary">
      <tr>
        <th>ชื่อหนังสือ</th>
        <th>รายละเอียดหนังสือ</th>
        <th>จำนวนเล่ม</th>
        <th>ราคา/เล่ม</th>
        <th>รวม</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $sum = 0;
      while ($row = mysqli_fetch_assoc($result_detail)) { 
        $sum += $row['total'];
      ?>
      <tr>
        <td><?=$row['pro_name']?></td>
        <td class="text-start">
          <?php if (!empty($row['Storyline'])) { ?><strong>เรื่องย่อ:</strong> <?=$row['Storyline']?><br><?php } ?>
          <?php if (!empty($row['detail'])) { ?><strong>รายละเอียด:</strong> <?=$row['detail']?><?php } ?>
        </td>
        <td><?=$row['qty']?></td>
        <td><?=number_format($row['price'],2)?></td>
        <td><?=number_format($row['total'],2)?></td>
      </tr>
      <?php } ?>
    </tbody>
    <tfoot class="table-secondary">
      <tr>
        <th colspan="4" class="text-end">ยอดรวมทั้งหมด</th>
        <th><?=number_format($sum,2)?></th>
      </tr>
    </tfoot>
  </table>

  <div class="text-center mt-4">
    <a href="show_product.php" class="btn btn-success px-4">กลับหน้าหลัก</a>
  </div>
</div>
</body>
</html>
