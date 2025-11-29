<?php
session_start();

if (isset($_GET['Line'])) {
    $Line = $_GET['Line'];

    // ลบสินค้าออกจากตะกร้า
    if (isset($_SESSION["strProductID"][$Line])) {
        unset($_SESSION["strProductID"][$Line]);
        unset($_SESSION["strQty"][$Line]);
    }
}

header("Location: cart.php"); // กลับไปหน้า cart
exit();
