<?php
include 'condb.php';

$sql = "
SELECT 
  o.order_id,
  o.fullname,
  o.email,
  o.phone,
  o.address,
  o.slip,
  o.created_at,
  GROUP_CONCAT(od.pro_name SEPARATOR ', ') AS book_names,
  GROUP_CONCAT(od.image SEPARATOR ',') AS book_images,
  GROUP_CONCAT(od.qty SEPARATOR ',') AS qtys
FROM orders o
LEFT JOIN Order_detail od ON o.order_id = od.order_id
GROUP BY o.order_id
ORDER BY o.order_id DESC
";

$result = mysqli_query($db, $sql);
if (!$result) {
    die("❌ SQL Error: " . mysqli_error($db));
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการคำสั่งซื้อ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body { 
      background-color: #f8f9fa; 
      font-family: "Kanit", sans-serif; 
    }

    .header-box {
      background: linear-gradient(to right, #6366f1, #8b5cf6);
      color: white;
      padding: 30px 20px;
      border-radius: 12px;
      margin-bottom: 25px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .thumbnail-slip, .thumbnail-book {
      width: 70px;
      height: auto;
      cursor: pointer;
      transition: transform 0.3s ease;
    }
    .thumbnail-slip:hover, .thumbnail-book:hover {
      transform: scale(1.1);
    }
    .modal-img { 
      max-width: 100%; 
      height: auto; 
    }
    .btn-back { 
      margin-bottom: 20px; 
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="header-box">
    <h2 class="fw-bold mb-1">📦 จัดการคำสั่งซื้อ</h2>
    <p class="mb-0">ดูข้อมูลคำสั่งซื้อและหนังสือที่ลูกค้าสั่ง</p>
  </div>

  <div class="text-end btn-back">
    <a href="admin.php" class="btn btn-outline-primary">🔙 กลับหน้าหลัก</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>เลขคำสั่งซื้อ</th>
          <th>ชื่อผู้สั่ง</th>
          <th>หนังสือที่สั่ง</th>
          <th>จำนวนรวม</th>
          <th>สลิปโอนเงิน</th>
          <th>วันที่สั่ง</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { 
          $bookNames = explode(',', $row['book_names']);
          $bookImages = explode(',', $row['book_images']);
          $qtys = explode(',', $row['qtys']);
        ?>
        <tr>
          <td><?= $row['order_id']; ?></td>
          <td><?= htmlspecialchars($row['fullname']); ?></td>
          <td class="text-start">
            <?php 
              for ($i = 0; $i < count($bookNames); $i++) { 
                $img = isset($bookImages[$i]) ? trim($bookImages[$i]) : '';
                $name = isset($bookNames[$i]) ? trim($bookNames[$i]) : '';
                $qty = isset($qtys[$i]) ? trim($qtys[$i]) : '';
            ?>
              <div class="d-flex align-items-center mb-2">
                <?php if ($img) { ?>
                  <img src="img/<?= htmlspecialchars($img); ?>" 
                       class="thumbnail-book rounded shadow-sm me-2" 
                       alt="Book">
                <?php } ?>
                <span><?= htmlspecialchars($name); ?> 
                  <span class="text-muted">(<?= $qty; ?> เล่ม)</span>
                </span>
              </div>
            <?php } ?>
          </td>
          <td><?= array_sum($qtys); ?></td>
          <td>
            <?php if (!empty($row['slip'])) { ?>
              <img src="slip/<?= htmlspecialchars($row['slip']); ?>" 
                   class="thumbnail-slip rounded shadow-sm"
                   alt="Slip"
                   data-bs-toggle="modal"
                   data-bs-target="#slipModal"
                   onclick="showSlip('slip/<?= htmlspecialchars($row['slip']); ?>')">
            <?php } else { echo "-"; } ?>
          </td>
          <td><?= $row['created_at']; ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal สำหรับดูสลิปเต็ม -->
<div class="modal fade" id="slipModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">🖼️ ดูสลิปการโอนเงิน</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="slipFull" src="" class="modal-img rounded shadow">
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
