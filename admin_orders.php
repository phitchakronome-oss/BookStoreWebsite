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
  <title>📦 จัดการคำสั่งซื้อ | Bookshop Admin</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: url('https://cdn.pixabay.com/photo/2016/11/29/05/08/blur-1867768_1280.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', sans-serif;
    }
    .overlay {
      background: rgba(255,255,255,0.9);
      min-height: 100vh;
      padding-bottom: 40px;
    }
    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #f9c74f, #f9844a);
      box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
      font-size: 1.3rem;
    }
    .btn-light {
      background: #fff3cd;
      color: #d35400;
      border-radius: 8px;
      border: none;
      font-weight: 600;
    }
    .btn-light:hover {
      background: #f9e79f;
    }
    /* Card */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      background: #fffefc;
      padding: 25px;
      margin-top: 30px;
    }
    .card h3 {
      color: #d35400;
      font-weight: 700;
      margin-bottom: 20px;
    }
    /* Table */
    .table {
      border-radius: 10px;
      overflow: hidden;
    }
    thead.table-dark {
      background: linear-gradient(90deg, #f9844a, #f9c74f);
    }
    thead.table-dark th {
      color: #fff;
      font-weight: 600;
    }
    tbody tr:hover {
      background: #fff6e5;
    }
    /* Modal */
    .modal-content {
      border-radius: 15px;
    }
    .modal-header {
      background: #f9c74f;
      border-bottom: none;
      border-radius: 15px 15px 0 0;
    }
    .modal-title {
      font-weight: 700;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="overlay">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="admin.php">📚 Bookshop Admin</a>
      <div class="ml-auto">
        <a href="admin.php" class="btn btn-light btn-sm">กลับหน้าหลัก</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="card">
      <h3 class="mb-3">📦 รายการสั่งซื้อ</h3>
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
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
              <td class="text-left"><?= $row['address']; ?></td>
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
    </div>
  </div>
</div>

<!-- Modal -->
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
