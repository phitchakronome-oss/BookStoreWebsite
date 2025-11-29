<?php
session_start();
include 'condb.php'; // ต้องมี $db (mysqli)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

// ตรวจสอบตะกร้า
if (!isset($_SESSION['strProductID']) || count($_SESSION['strProductID']) == 0) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า'); window.location='show_product.php';</script>";
    exit;
}

$db->begin_transaction();

try {
    // ตัวอย่างข้อมูลลูกค้า (ในระบบที่มี login ให้ดึงจาก session)
    $customer_name = isset($_SESSION['customer_name']) ? $_SESSION['customer_name'] : 'ลูกค้าไม่ระบุ';
    $customer_tel = isset($_SESSION['customer_tel']) ? $_SESSION['customer_tel'] : '-';

    // 1) บันทึกตาราง orders (หลัก)
    $stmt = $db->prepare("INSERT INTO orders (customer_name, customer_tel, order_date, status) VALUES (?, ?, NOW(), ?)");
    $status = 'pending';
    $stmt->bind_param("sss", $customer_name, $customer_tel, $status);
    if (!$stmt->execute()) throw new Exception("Insert orders failed: " . $stmt->error);
    $orderID = $stmt->insert_id;
    $stmt->close();

    // 2) วน insert รายละเอียด และอัปเดตสต็อก
    for ($i = 0; $i <= (int) $_SESSION["intLine"]; $i++) {
        if (!empty($_SESSION["strProductID"][$i])) {
            $pro_id = $_SESSION["strProductID"][$i];
            $qty = (int) $_SESSION["strQty"][$i];

            // ดึงราคาปัจจุบันและสต็อก
            $pstmt = $db->prepare("SELECT price, stock FROM product WHERE pro_id = ? LIMIT 1");
            $pstmt->bind_param("s", $pro_id);
            $pstmt->execute();
            $pstmt->bind_result($price, $stock);
            if (!$pstmt->fetch()) {
                $pstmt->close();
                throw new Exception("Product not found: $pro_id");
            }
            $pstmt->close();

            // ถ้าต้องการตรวจสต็อก
            if ($stock < $qty) {
                throw new Exception("Stock not enough for product $pro_id");
            }

            $total = $price * $qty;

            // insert order_detail
            $stmt2 = $db->prepare("INSERT INTO order_detail (order_id, pro_id, qty, price, total) VALUES (?, ?, ?, ?, ?)");
            $stmt2->bind_param("isidd", $orderID, $pro_id, $qty, $price, $total);
            if (!$stmt2->execute()) {
                $stmt2->close();
                throw new Exception("Insert order_detail failed: " . $db->error);
            }
            $stmt2->close();

            // update stock (ถ้าต้องการ)
            $u = $db->prepare("UPDATE product SET stock = stock - ? WHERE pro_id = ?");
            $u->bind_param("is", $qty, $pro_id);
            if (!$u->execute()) {
                $u->close();
                throw new Exception("Update stock failed: " . $u->error);
            }
            $u->close();
        }
    }

    // commit ถ้าทุกอย่างเรียบร้อย
    $db->commit();

    // เคลียร์ตะกร้า
    unset($_SESSION["intLine"]);
    unset($_SESSION["strProductID"]);
    unset($_SESSION["strQty"]);

    // ไปหน้า QR code หรือ thankyou
    header("Location: QR_code.php?order_id=" . $orderID);
    exit;

} catch (Exception $e) {
    $db->rollback();
    error_log("Save order error: " . $e->getMessage());
    // ตามต้องการ แสดงข้อความผู้ใช้
    echo "<script>alert('บันทึกคำสั่งซื้อไม่สำเร็จ: " . addslashes($e->getMessage()) . "'); window.location='cart.php';</script>";
    exit;
}
