<?php 
session_start();
include 'condb.php';

// ตรวจสอบ session
if (!isset($_SESSION["intLine"]) || !is_numeric($_SESSION["intLine"])) {
    $_SESSION["intLine"] = -1;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>Cart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

  <style>
    :root{
      --bg-1: #e8f8fb;
      --card-bg: rgba(255,255,255,0.95);
      --accent-1: #5b21b6;
      --accent-2: #06b6d4;
      --muted: #6b7280;
      --shadow-1: 0 10px 30px rgba(11,22,50,0.06);
      --radius-lg: 12px;
    }

    html,body { height:100%; }
    body {
      margin:0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--bg-1), #f3fbf6);
      display:flex;
      justify-content:center;
      align-items:flex-start;
      padding:32px 16px;
    }

    .cart-wrapper {
      width:100%;
      max-width:1000px;
    }

    .cart-card {
      position: relative; /* เพื่อวางปุ่มมุมบนขวาเป็น relative กับการ์ด */
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding:20px;
      box-shadow: var(--shadow-1);
      border: 1px solid rgba(10,20,40,0.04);
    }

    .cart-header {
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:14px;
      gap:12px;
    }
    .cart-left {
      display:flex;
      align-items:center;
      gap:12px;
    }
    .cart-title { font-size:1.25rem; font-weight:700; color:#0b1220; }
    .cart-sub { color:var(--muted); font-size:0.95rem; }

    .table { border-radius: 10px; overflow: hidden; margin-bottom: 0; }
    .table thead th {
      background: linear-gradient(90deg, rgba(91,33,182,0.06), rgba(6,182,212,0.06));
      color:#06364a;
      border: none;
      font-weight:700;
    }
    .table td, .table th { border-top: none; vertical-align: middle; }
    .product-img { width:72px; height:72px; border-radius:10px; object-fit:cover; box-shadow: 0 6px 18px rgba(6,22,34,0.06); }

    .cart-footer {
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      margin-top:18px;
      flex-wrap:wrap;
    }
    .amount { font-size:1.05rem; font-weight:700; color:#064e3b; }
    .muted { color:var(--muted); }

    .btn-base {
      border-radius: 10px;
      padding:9px 16px;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:8px;
      border: none;
      cursor:pointer;
      text-decoration:none;
    }
    .btn-ghost { background:#fff; border:1px solid rgba(6,22,34,0.06); color:#0f172a; }
    .btn-primary { background: linear-gradient(90deg,var(--accent-1),var(--accent-2)); color:#fff; }

    .empty-cart { padding: 40px 20px; text-align:center; color:var(--muted); }

    /* ---- ปุ่มไอคอนกลมล้างขาว มุมบนขวา ---- */
    .icon-back-white {
      position: absolute;
      top: 14px;
      right: 14px;
      width:46px;
      height:46px;
      border-radius:50%;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      background:#fff;
      color:#111827;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      border:1px solid rgba(0,0,0,0.05);
      cursor:pointer;
      text-decoration:none;
      font-size:18px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .icon-back-white:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 10px 28px rgba(0,0,0,0.14);
    }
    .icon-back-white:active { transform: translateY(-1px); }

    /* tooltip custom */
    .tooltip-inner {
      background: #111827;
      color: #fff;
      font-weight:600;
      border-radius:6px;
      padding:6px 10px;
    }
    .tooltip.bs-tooltip-auto[data-popper-placement^="top"] .arrow::before {
      border-top-color: #111827;
    }

    @media (max-width:768px) {
      .product-img { width:58px; height:58px; }
      .icon-back-white { width:44px; height:44px; font-size:17px; top:10px; right:10px; }
    }
  </style>
</head>
<body>

<div class="cart-wrapper">
  <div class="cart-card">
    <!-- ปุ่มไอคอนกลมล้างขาว: กลับไปหน้า show_product.php -->
    <a href="show_product.php" 
       class="icon-back-white" 
       role="button" 
       data-bs-toggle="tooltip" 
       data-bs-placement="bottom" 
       title="กลับไปเลือกสินค้า" 
       aria-label="กลับไปเลือกสินค้า">←</a>

    <div class="cart-header">
      <div class="cart-left">
        <div>
          <div class="cart-title">🛒 ตะกร้าสินค้า</div>
          <div class="cart-sub">ตรวจสอบรายการก่อนยืนยันการสั่งซื้อ</div>
        </div>
      </div>

      <div class="text-end">
        <?php
          $countItems = 0;
          if (isset($_SESSION['strProductID']) && is_array($_SESSION['strProductID'])) {
            foreach($_SESSION['strProductID'] as $pid) if (!empty($pid)) $countItems++;
          }
        ?>
        <div class="muted">ชิ้นในตะกร้า: <strong><?= $countItems ?></strong></div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle text-center bg-white">
        <thead>
          <tr>
            <th style="width:6%;">#</th>
            <th style="width:12%;">รูป</th>
            <th class="text-start">ชื่อสินค้า</th>
            <th style="width:12%;">ราคา</th>
            <th style="width:10%;">จำนวน</th>
            <th style="width:12%;">รวม</th>
            <th style="width:8%;">ลบ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sumPrice = 0;
          $m = 1;
          $hasItem = false;

          for ($i = 0; $i <= (int) $_SESSION["intLine"]; $i++) {
            if (!empty($_SESSION["strProductID"][$i])) {
              $hasItem = true;
              $productId = mysqli_real_escape_string($db, $_SESSION["strProductID"][$i]);

              $sql1 = "SELECT * FROM product WHERE pro_id = '$productId' LIMIT 1";
              $result1 = mysqli_query($db, $sql1);
              if (!$result1) continue;
              $row_pro = mysqli_fetch_array($result1);
              if (!$row_pro) continue;

              $qty = (int) $_SESSION["strQty"][$i];
              $price = (float) $row_pro['price'];
              $sum = $qty * $price;
              $sumPrice += $sum;
          ?>
          <tr>
            <td><?= $m ?></td>
            <td class="text-start">
              <?php if (!empty($row_pro['image']) && file_exists("img/".$row_pro['image'])): ?>
                <img src="img/<?= htmlspecialchars($row_pro['image']) ?>" alt="<?= htmlspecialchars($row_pro['pro_name']) ?>" class="product-img">
              <?php else: ?>
                <img src="img/no-image.png" alt="no image" class="product-img">
              <?php endif; ?>
            </td>
            <td class="text-start"><?= htmlspecialchars($row_pro['pro_name']) ?></td>
            <td><?= number_format($price, 2) ?> ฿</td>
            <td><?= $qty ?></td>
            <td class="text-start"><?= number_format($sum, 2) ?> ฿</td>
            <td>
              <form method="post" action="del.php" style="display:inline;" onsubmit="return confirm('ยืนยันการลบสินค้าชิ้นนี้หรือไม่?');">
                <input type="hidden" name="Line" value="<?= $i ?>">
                <button type="submit" class="btn-base btn-ghost" style="padding:6px 10px;">ลบ</button>
              </form>
            </td>
          </tr>
          <?php
              $m++;
            }
          } // end loop
          ?>

          <?php if (!$hasItem): ?>
            <tr>
              <td colspan="7">
                <div class="empty-cart">
                  <p class="fs-5 mb-2">ยังไม่มีสินค้าในตะกร้า</p>
                  <a href="show_product.php" class="btn-base btn-ghost">เลือกสินค้าเลย</a>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>

        <?php if ($hasItem): ?>
        <tfoot>
          <tr>
            <td colspan="4" class="text-end pe-3"><strong>รวมทั้งหมด</strong></td>
            <td colspan="2" class="text-start"><strong class="amount"><?= number_format($sumPrice, 2) ?> บาท</strong></td>
            <td></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>

    <?php if ($hasItem): ?>
    <div class="cart-footer">
      <div>
        <div class="muted">ยอดสุทธิ</div>
        <div class="amount"><?= number_format($sumPrice, 2) ?> บาท</div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="show_product.php" class="btn-base btn-ghost">➕ เลือกสินค้าเพิ่ม</a>

        <form method="post" action="save_order.php" onsubmit="return confirm('ยืนยันการสั่งซื้อสินค้า?');" style="margin:0;">
          <button type="submit" class="btn-base btn-primary">✅ ยืนยันการซื้อสินค้า</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

  </div> <!-- cart-card -->
</div> <!-- cart-wrapper -->

<script>
  // เปิดใช้งาน Bootstrap tooltip
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function (el) {
    new bootstrap.Tooltip(el);
  });
</script>

</body>
</html>
