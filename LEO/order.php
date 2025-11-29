<?php
session_start();
include 'condb.php';

// รับค่าพารามิเตอร์
$id = isset($_GET['id']) ? $_GET['id'] : "";
$action = isset($_GET['action']) ? $_GET['action'] : "";
$line = isset($_GET['line']) ? intval($_GET['line']) : null;

// ✅ กรณีเพิ่มสินค้าจากหน้าสินค้า
if ($action == "" && $id != "") {
    if (!isset($_SESSION["intLine"])) {
        $_SESSION["intLine"] = 0;
        $_SESSION["strProductID"][0] = $id;
        $_SESSION["strQty"][0] = 1;
    } else {
        $key = array_search($id, $_SESSION["strProductID"]);
        if ($key !== false) {
            $_SESSION["strQty"][$key]++;
        } else {
            $_SESSION["intLine"]++;
            $newLine = $_SESSION["intLine"];
            $_SESSION["strProductID"][$newLine] = $id;
            $_SESSION["strQty"][$newLine] = 1;
        }
    }
}

// ✅ กรณีกด + / - จาก cart.php
if ($action == "plus" && $line !== null) {
    $_SESSION["strQty"][$line]++;
}

if ($action == "minus" && $line !== null) {
    if ($_SESSION["strQty"][$line] > 1) {
        $_SESSION["strQty"][$line]--;
    } else {
        unset($_SESSION["strProductID"][$line]);
        unset($_SESSION["strQty"][$line]);
    }
}

// ✅ กลับไปที่ cart
header("location:cart.php");
exit();
