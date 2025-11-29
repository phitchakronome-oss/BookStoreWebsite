<?php
include 'condb.php';
session_start();

// if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM contact_messages WHERE id = $id";
    if (mysqli_query($db, $sql)) {
        echo "<script>alert('ลบข้อความเรียบร้อยแล้ว'); window.location='admin_report.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด'); history.back();</script>";
    }
}
?>
