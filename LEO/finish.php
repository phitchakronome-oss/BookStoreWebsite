<?php
include 'condb.php';
session_start();

if (isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($db, $_POST['fullname']);
    $email    = mysqli_real_escape_string($db, $_POST['email']);
    $phone    = mysqli_real_escape_string($db, $_POST['phone']);
    $address  = mysqli_real_escape_string($db, $_POST['address']);

    // 📂 โฟลเดอร์เก็บสลิป
    $targetDir = "slip/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileTmp  = $_FILES["slip"]["tmp_name"];
    $fileName = time() . "_" . basename($_FILES["slip"]["name"]);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // ✅ ตรวจสอบประเภทไฟล์
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($fileType, $allowedTypes)) {
        die("❌ รองรับเฉพาะไฟล์ภาพ: JPG, PNG, GIF เท่านั้น");
    }

    // ✅ อัปโหลดและบันทึกคำสั่งซื้อหลัก
    if (move_uploaded_file($fileTmp, $targetFile)) {
        $sql = "INSERT INTO orders (fullname, email, phone, address, slip, created_at)
                VALUES ('$fullname', '$email', '$phone', '$address', '$fileName', NOW())";

        if (mysqli_query($db, $sql)) {
            $orderID = mysqli_insert_id($db); // ได้ order_id ล่าสุด

            if ($orderID > 0 && isset($_SESSION["intLine"])) {
                // ✅ วนลูปบันทึกรายการสินค้า
                for ($i = 0; $i <= (int) $_SESSION["intLine"]; $i++) {
                    if (!empty($_SESSION["strProductID"][$i])) {
                        $pro_id = $_SESSION["strProductID"][$i];
                        $qty = $_SESSION["strQty"][$i];

                        // ดึงราคาสินค้าจากฐานข้อมูล
                        $sqlPro = "SELECT price FROM product WHERE pro_id = '$pro_id'";
                        $resultPro = mysqli_query($db, $sqlPro);
                        $rowPro = mysqli_fetch_assoc($resultPro);
                        $price = $rowPro['price'];
                        $total = $price * $qty;

                        // Insert order_detail
                      // ✅ ดึงข้อมูลสินค้าทั้งชื่อและรูปภาพ
$sqlPro = "SELECT pro_name, image, price FROM product WHERE pro_id = '$pro_id'";
$resultPro = mysqli_query($db, $sqlPro);
$rowPro = mysqli_fetch_assoc($resultPro);

$pro_name = mysqli_real_escape_string($db, $rowPro['pro_name']);
$image    = mysqli_real_escape_string($db, $rowPro['image']);
$price    = $rowPro['price'];
$total    = $price * $qty;

// ✅ บันทึกรายละเอียดสินค้า
$sqlDetail = "INSERT INTO Order_detail (order_id, pro_id, pro_name, image, qty, price, total)
              VALUES ('$orderID', '$pro_id', '$pro_name', '$image', '$qty', '$price', '$total')";
mysqli_query($db, $sqlDetail);

                    }
                }
            }

            // ✅ เคลียร์ตะกร้า
            unset($_SESSION["intLine"]);
            unset($_SESSION["strProductID"]);
            unset($_SESSION["strQty"]);

            $success = true;
        } else {
            die("❌ เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($db));
        }
    } else {
        die("❌ ไม่สามารถอัปโหลดไฟล์ได้");
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ยืนยันการชำระเงิน</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f7fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .success-box {
      background: #fff;
      border-radius: 12px;
      padding: 40px 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .success-icon {
      font-size: 3rem;
      color: #28a745;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="success-box text-center">
    <?php if (isset($success) && $success): ?>
      <div class="success-icon mb-3">✅</div>
      <h3 class="text-success mb-3">การชำระเงินสำเร็จ</h3>
      <p>ขอบคุณที่ใช้บริการของเรา!<br>ทางเราจะดำเนินการจัดส่งสินค้าให้เร็วที่สุด</p>
      <a href="show_product.php" class="btn btn-primary mt-4">🛍️ กลับไปเลือกซื้อสินค้า</a>
    <?php else: ?>
      <div class="text-danger">❌ ไม่สามารถดำเนินการได้</div>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
