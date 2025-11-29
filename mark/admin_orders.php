<?php
include 'condb.php';

// ดึงข้อมูลคำสั่งซื้อ
$sql = "SELECT * FROM orders ORDER BY order_id DESC";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการคำสั่งซื้อ</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3 class="mb-4">📦 รายการสั่งซื้อ</h3>
  <table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
      <tr>
        <th>เลขที่คำสั่งซื้อ</th>
        <th>ชื่อผู้สั่ง</th>
        <th>อีเมล</th>
        <th>เบอร์โทร</th>
        <th>ที่อยู่</th>
        <th>สลิปโอนเงิน</th>
        <th>วันที่สั่ง</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $row['order_id']; ?></td>
        <td><?= $row['fullname']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['phone']; ?></td>
        <td><?= $row['address']; ?></td>
        <td>
  <?php if(!empty($row['slip'])) { ?>
    <img src="slip/<?= $row['slip']; ?>" width="80" class="rounded shadow-sm"
         style="cursor:pointer"
         data-bs-toggle="modal" data-bs-target="#slipModal"
         onclick="showSlip('slip/<?= $row['slip']; ?>')">
  <?php } else { echo "-"; } ?>
</td>

        <td><?= $row['created_at']; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Modal ดูรูปเต็ม -->
<div class="modal fade" id="slipModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">🖼️ สลิปการโอนเงิน</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
  <img id="slipFull" src="" class="img-fluid rounded shadow">
</div>

    </div>
  </div>
</div>

<script>
function showSlip(src) {
    document.getElementById("slipFull").src = src;
}
</script>

</body>
</html>
