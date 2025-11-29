<?php
session_start();

// ย้ายมาใช้ POST เพื่อความปลอดภัย
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

if (!isset($_POST['Line'])) {
    header('Location: cart.php');
    exit;
}

$line = (int) $_POST['Line'];

// ลบรายการจาก session หากมี
if (isset($_SESSION['strProductID'][$line])) {
    unset($_SESSION['strProductID'][$line]);
}
if (isset($_SESSION['strQty'][$line])) {
    unset($_SESSION['strQty'][$line]);
}

// รีเซ็ตให้เป็น index เรียงใหม่ (0..n-1)
$newProd = [];
$newQty = [];
if (!empty($_SESSION['strProductID']) && is_array($_SESSION['strProductID'])) {
    foreach ($_SESSION['strProductID'] as $v) {
        if (!empty($v)) $newProd[] = $v;
    }
}
if (!empty($_SESSION['strQty']) && is_array($_SESSION['strQty'])) {
    foreach ($_SESSION['strQty'] as $q) {
        // ยอมรับ 0 ถ้าจำเป็น
        if ($q !== null && $q !== '') $newQty[] = $q;
    }
}

$_SESSION['strProductID'] = array_values($newProd);
$_SESSION['strQty'] = array_values($newQty);
$_SESSION['intLine'] = count($_SESSION['strProductID']) - 1;

header('Location: cart.php');
exit;
