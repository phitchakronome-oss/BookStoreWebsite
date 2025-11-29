<?php
include 'condb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $message = mysqli_real_escape_string($db, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message, created_at)
            VALUES ('$name', '$email', '$message', NOW())";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('ส่งข้อความเรียบร้อยแล้ว ขอบคุณที่ติดต่อเรา'); window.location='contact.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่'); history.back();</script>";
    }
}
?>
