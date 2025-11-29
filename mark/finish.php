<?php
include 'condb.php';
session_start();

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];

    // 📂 โฟลเดอร์เก็บ slip
    $targetDir = "slip/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // ตั้งชื่อไฟล์ใหม่กันซ้ำ
    $fileName = time() . "_" . basename($_FILES["slip"]["name"]);
    $targetFile = $targetDir . $fileName;

    

    if (move_uploaded_file($_FILES["slip"]["tmp_name"], $targetFile)) {
        // บันทึกลง DB (เก็บแค่ชื่อไฟล์)
        $sql = "INSERT INTO orders (fullname, email, phone, address, slip, created_at)
                VALUES ('$fullname', '$email', '$phone', '$address', '$fileName', NOW())";
        mysqli_query($db, $sql);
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
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center my-5">
  <h2 class="text-success">✅ ชำระเงินเรียบร้อย</h2>
  <p>ขอบคุณที่ใช้บริการค่ะ</p>
  <a href="show_product.php" class="btn btn-primary mt-3">กลับไปเลือกสินค้า</a>
</div>

</body>
</html>
