<?php
include 'condb.php';

// ดึงข้อมูลหมวดหมู่
$type_sql = "SELECT * FROM type ORDER BY type_name ASC";
$type_result = mysqli_query($db, $type_sql);

// เมื่อกดปุ่มบันทึก
if (isset($_POST['submit'])) {
    $pro_name  = $_POST['pro_name'];
    $storyline = $_POST['storyline'];
    $detail    = $_POST['detail'];
    $type_id   = $_POST['type_id'];
    $price     = $_POST['price'];
    $amount    = $_POST['amount'];
    $image     = "";

    // ตรวจสอบการอัปโหลดรูป
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $target_dir = "img/";
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // บันทึกข้อมูล
    $sql = "INSERT INTO product (pro_name, Storyline, detail, type_id, price, amount, image)
            VALUES ('$pro_name', '$storyline', '$detail', '$type_id', '$price', '$amount', '$image')";
    if (mysqli_query($db, $sql)) {
        echo "<script> alert('✅ เพิ่มสินค้าสำเร็จ!'); window.location.href = 'admin.php'; </script>";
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
        /* 🌈 Navbar */
        .navbar {
            background: linear-gradient(90deg, #f9c74f, #f9844a);
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 700;
            color: #fff !important;
            font-size: 1.4rem;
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
        /* 🌸 Card ฟอร์ม */
        .container {
            margin-top: 60px;
            max-width: 780px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            background: #fffefc;
            padding: 30px;
            position: relative;
        }
        .card:before {
            content: "📖";
            font-size: 60px;
            position: absolute;
            top: -35px;
            left: 50%;
            transform: translateX(-50%);
            background: #fff;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .card h3 {
            color: #d35400;
            font-weight: 700;
            margin-top: 20px;
        }
        /* 🌟 Input Style */
        .form-group label {
            font-weight: 600;
            color: #7b4b1e;
        }
        .form-control, .form-control-file, select {
            border-radius: 8px;
            border: 1px solid #f0d9b5;
            transition: 0.2s;
            background: #fffdf7;
        }
        .form-control:focus, select:focus {
            border-color: #f4a261;
            box-shadow: 0 0 6px rgba(243,156,18,0.5);
        }
        /* 🌟 ปุ่ม */
        .btn-save {
            background: linear-gradient(45deg, #f9844a, #f9c74f);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 30px;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(249,132,74,0.3);
            transition: 0.3s;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(249,132,74,0.5);
        }
        .btn-secondary {
            border-radius: 8px;
            padding: 10px 25px;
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

    <!-- ฟอร์มเพิ่มสินค้า -->
    <div class="container">
        <div class="card">
          <br>
            <h3 class="text-center mb-4">➕ เพิ่มสินค้าใหม่</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>ชื่อสินค้า:</label>
                    <input type="text" name="pro_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>แนวเรื่อง (Storyline):</label>
                    <input type="text" name="storyline" class="form-control" placeholder="เช่น รัก, แอ็คชั่น, แฟนตาซี" required>
                </div>
                <div class="form-group">
                    <label>รายละเอียดสินค้า:</label>
                    <textarea name="detail" class="form-control" rows="3" placeholder="รายละเอียดโดยย่อเกี่ยวกับสินค้า"></textarea>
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
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>ราคา (บาท):</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>จำนวนสินค้า:</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>อัปโหลดรูปภาพ:</label>
                    <input type="file" name="image" class="form-control-file" accept="image/*">
                </div>
                <div class="text-center mt-4">
                    <button type="submit" name="submit" class="btn btn-save">💾 บันทึกสินค้า</button>
                    <a href="admin.php" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
