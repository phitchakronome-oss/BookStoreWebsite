<?php
session_start();
include 'condb.php';

// ✅ ถ้าไม่มีสินค้าในตะกร้า
if (!isset($_SESSION["intLine"])) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า');window.location='show_product.php';</script>";
    exit();
}

$sumPrice = 0;

// ✅ ตรวจสอบ session ลูกค้า
if (!isset($_SESSION['fullname']) || !isset($_SESSION['email'])) {
    echo "<script>alert('ไม่พบข้อมูลลูกค้าใน session');window.location='checkout.php';</script>";
    exit();
}

// ✅ บันทึกคำสั่งซื้อหลัก (orders)
$sql_order = "INSERT INTO orders (fullname, email, phone, address)
              VALUES (
                '" . mysqli_real_escape_string($db, $_SESSION['fullname']) . "',
                '" . mysqli_real_escape_string($db, $_SESSION['email']) . "',
                '" . mysqli_real_escape_string($db, $_SESSION['phone']) . "',
                '" . mysqli_real_escape_string($db, $_SESSION['address']) . "'
              )";
$save_order = mysqli_query($db, $sql_order) or die("❌ เกิดข้อผิดพลาดบันทึกคำสั่งซื้อหลัก: " . mysqli_error($db));

// ✅ ดึง order_id ล่าสุด
$orderID = mysqli_insert_id($db);
if (!$orderID) {
    die("❌ ไม่สามารถดึงหมายเลขคำสั่งซื้อ (order_id) ได้");
}

// ✅ วนลูปเก็บรายละเอียดสินค้า
for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
    if (!empty($_SESSION["strProductID"][$i])) {

        $pro_id = $_SESSION["strProductID"][$i];
        $qty = $_SESSION["strQty"][$i];

        $sql1 = "SELECT * FROM product WHERE pro_id = '$pro_id'";
        $result1 = mysqli_query($db, $sql1) or die("❌ อ่านข้อมูลสินค้าไม่ได้: " . mysqli_error($db));
        $row = mysqli_fetch_array($result1);

        if (!$row) {
            die("❌ ไม่พบสินค้า ID: $pro_id");
        }

        $pro_name = $row['pro_name'];
        $image = $row['image'];
        $price = $row['price'];
        $total = $qty * $price;
        $sumPrice += $total;

        // ✅ บันทึก order_details (ชื่อ+รูป)
       $sql_detail = "INSERT INTO Order_detail (order_id, pro_id, pro_name, image, qty, price, total)
               VALUES (
                 '$orderID',
                 '$pro_id',
                 '" . mysqli_real_escape_string($db, $row['pro_name']) . "',
                 '" . mysqli_real_escape_string($db, $row['image']) . "',
                 '$qty',
                 '$price',
                 '$total'
               )";
mysqli_query($db, $sql_detail);

}

// ✅ เคลียร์ตะกร้า
unset($_SESSION["intLine"]);
unset($_SESSION["strProductID"]);
unset($_SESSION["strQty"]);

// ✅ ไปหน้าชำระเงิน (QR code)
echo "<script>
        alert('✅ บันทึกคำสั่งซื้อเรียบร้อย!');
        window.location='QR_code.php?order_id=$orderID';
      </script>";
?>
