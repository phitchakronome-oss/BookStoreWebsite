<?php
include 'condb.php';

if(!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$pro_id = $_GET['id'];

// ดึงข้อมูลสินค้าที่ต้องการแก้ไข
$sql = "SELECT * FROM product WHERE pro_id = $pro_id";
$result = mysqli_query($db, $sql);
$product = mysqli_fetch_assoc($result);

// ดึงหมวดหมู่ทั้งหมด
$type_sql = "SELECT * FROM type ORDER BY type_name ASC";
$type_result = mysqli_query($db, $type_sql);

// เมื่อกดบันทึกการแก้ไข
if(isset($_POST['submit'])) {
    $pro_name = $_POST['pro_name'];
    $type_id = $_POST['type_id'];
    $price = $_POST['price'];
    $detail = $_POST['detail'];

    if($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $target = "img/".basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $sql_update = "UPDATE product SET pro_name='$pro_name', type_id='$type_id', price='$price', detail='$detail', image='$image' WHERE pro_id=$pro_id";
    } else {
        $sql_update = "UPDATE product SET pro_name='$pro_name', type_id='$type_id', price='$price', detail='$detail' WHERE pro_id=$pro_id";
    }

    mysqli_query($db, $sql_update);
    mysqli_close($db);
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>แก้ไขสินค้า | Bookshop Admin</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<style>
    body {
        background-color: #f2f0ff;
        font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
        background-color: #6f42c1;
        padding: 15px 30px;
    }
    .navbar-brand, .nav-link {
        color: white !important;
    }
    .container {
        max-width: 720px;
        margin: 40px auto;
    }
    .card {
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        background-color: #fff;
    }
    .card h2 {
        color: #6f42c1;
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }
    label {
        font-weight: 600;
        color: #4a148c;
    }
    input.form-control, select.form-control, textarea.form-control {
        border-radius: 8px;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
        padding: 10px;
    }
    input.form-control:focus, select.form-control:focus, textarea.form-control:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 8px rgba(111,66,193,0.2);
    }
    .btn-gradient {
        background: linear-gradient(90deg, #6f42c1, #8c61ff);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        background: linear-gradient(90deg, #59359c, #7f3fff);
    }
    .btn-secondary {
        border-radius: 8px;
        padding: 10px 25px;
        transition: all 0.3s ease;
    }
    .img-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }
    footer {
        text-align: center;
        margin-top: 40px;
        padding: 15px;
        background-color: #f3edff;
        color: #6f42c1;
        border-top: 2px solid #6f42c1;
        border-radius: 0 0 12px 12px;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="#">📚 Bookshop Admin</a>
    <div class="ml-auto">
        <a href="admin.php" class="btn btn-light btn-sm">กลับหน้าหลัก</a>
    </div>
</nav>

<!-- Edit Form -->
<div class="container">
    <div class="card">
        <h2>แก้ไขสินค้า</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" name="pro_name" class="form-control" value="<?= $product['pro_name'] ?>" required>
            </div>
            <div class="form-group">
                <label>หมวดหมู่</label>
                <select name="type_id" class="form-control" required>
                    <?php while($type = mysqli_fetch_array($type_result)) { ?>
                        <option value="<?= $type['type_id'] ?>" <?= $type['type_id']==$product['type_id']?'selected':'' ?>>
                            <?= $type['type_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>ราคา</label>
                <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>รายละเอียด</label>
                <textarea name="detail" class="form-control" rows="4"><?= $product['detail'] ?></textarea>
            </div>
            <div class="form-group">
                <label>รูปภาพ (อัพโหลดใหม่ถ้าต้องการเปลี่ยน)</label><br>
                <img src="img/<?= $product['image'] ?>" alt="Preview" class="img-preview"><br>
                <input type="file" name="image" class="form-control-file">
            </div>
            <div class="text-center">
                <button type="submit" name="submit" class="btn btn-gradient mr-2">บันทึกการแก้ไข</button>
                <a href="admin.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<footer>
    © <?=date("Y")?> Bookshop Admin | All Rights Reserved.
</footer>

</body>
</html>
