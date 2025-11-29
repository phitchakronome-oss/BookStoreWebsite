<?php
include 'condb.php';

// ดึงข้อมูลหมวดหมู่สินค้าจากตาราง type
$type_sql = "SELECT * FROM type ORDER BY type_name ASC";
$type_result = mysqli_query($db, $type_sql);

// เมื่อกดปุ่มบันทึก
if (isset($_POST['submit'])) {
    $pro_name = $_POST['pro_name'];
    $detail = $_POST['detail'];
    $type_id = $_POST['type_id'];
    $price = $_POST['price'];
    $amount = $_POST['amount'];
    $image = "";

    // ตรวจสอบการอัปโหลดรูป
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $target_dir = "img/";
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // บันทึกข้อมูลสินค้า
    $sql = "INSERT INTO product (pro_name, detail, type_id, price, amount, image) 
            VALUES ('$pro_name', '$detail', '$type_id', '$price', '$amount', '$image')";
    
    if (mysqli_query($db, $sql)) {
        // ✅ บันทึกสำเร็จ -> เด้งกลับหน้า admin.php
        echo "<script>
                alert('✅ เพิ่มสินค้าสำเร็จ!');
                window.location.href = 'admin.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('❌ เกิดข้อผิดพลาด: " . mysqli_error($db) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เพิ่มสินค้าใหม่ | Bookshop Admin</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <style>
    body { background-color: #f9f8ff; font-family: 'Segoe UI', sans-serif; }
    .navbar { background-color: #6f42c1; }
    .navbar-brand, .nav-link { color: white !important; }
    .container { margin-top: 40px; max-width: 700px; }
    .btn-save { background-color: #6f42c1; color: white; border: none; }
    .btn-save:hover { background-color: #59359c; }
    .card { border: 2px solid #e8ddff; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="admin.php">📚 Bookshop Admin</a>
    <div class="ml-auto">
      <a href="admin.php" class="btn btn-light btn-sm">กลับหน้าหลัก</a>
      <a href="form_login.php" class="btn btn-danger btn-sm">ออกจากระบบ</a>
    </div>
  </div>
</nav>

<!-- ฟอร์มเพิ่มสินค้า -->
<div class="container">
  <div class="card shadow-sm p-4">
    <h3 class="text-center mb-4">➕ เพิ่มสินค้าใหม่</h3>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>ชื่อสินค้า:</label>
        <input type="text" name="pro_name" class="form-control" required>
      </div>
      <div class="form-group">
        <label>รายละเอียดสินค้า:</label>
        <textarea name="detail" class="form-control" rows="3"></textarea>
      </div>
      <div class="form-group">
        <label>หมวดหมู่สินค้า:</label>
        <select name="type_id" class="form-control" required>
          <option value="">-- เลือกหมวดหมู่ --</option>
          <?php while($type = mysqli_fetch_assoc($type_result)) { ?>
            <option value="<?= $type['type_id'] ?>"><?= $type['type_name'] ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label>ราคา (บาท):</label>
        <input type="number" name="price" class="form-control" step="0.01" required>
      </div>
      <div class="form-group">
        <label>จำนวนสินค้า:</label>
        <input type="number" name="amount" class="form-control" required>
      </div>
      <div class="form-group">
        <label>อัปโหลดรูปภาพ:</label>
        <input type="file" name="image" class="form-control-file" accept="image/*">
      </div>
      <div class="text-center mt-4">
        <button type="submit" name="submit" class="btn btn-save px-4">บันทึกสินค้า</button>
        <a href="admin.php" class="btn btn-secondary px-4">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
