<?php
$hostname_surachet = "localhost";
$database_surachet = "u299560388_2568gp12";
$username_surachet = "u299560388_2568gp12";
$password_surachet = "Gp12@2478";

// เชื่อมต่อฐานข้อมูล
$conn = mysql_pconnect($hostname_surachet, $username_surachet, $password_surachet) 
    or trigger_error(mysql_error(), E_USER_ERROR);
mysql_select_db($database_surachet, $conn);

// เมื่อผู้ใช้กดปุ่มสมัครสมาชิก
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysql_real_escape_string($_POST['fullname']);
    $email = mysql_real_escape_string($_POST['email']);
    $password = mysql_real_escape_string($_POST['password']);
    $confirm = mysql_real_escape_string($_POST['confirm_password']);

    // ตรวจสอบรหัสผ่านว่าตรงกันหรือไม่
    if ($password !== $confirm) {
        echo "<script>alert('รหัสผ่านไม่ตรงกัน กรุณากรอกใหม่'); window.history.back();</script>";
        exit();
    }

    // ตรวจสอบว่าอีเมลนี้มีอยู่แล้วหรือไม่
    $checkSQL = "SELECT * FROM users WHERE email = '$email'";
    $result = mysql_query($checkSQL);
    if (mysql_num_rows($result) > 0) {
        echo "<script>alert('อีเมลนี้มีอยู่แล้ว กรุณาใช้อีเมลอื่น');</script>";
    } else {
        // บันทึกข้อมูลใหม่ (รหัสผ่านไม่เข้ารหัส)
        $insertSQL = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        if (mysql_query($insertSQL)) {
            echo "<script>alert('สมัครสมาชิกเรียบร้อยแล้ว! กรุณาเข้าสู่ระบบ'); window.location='form_login.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาดในการสมัครสมาชิก กรุณาลองใหม่อีกครั้ง');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>สมัครสมาชิก</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background-color: #f8f9fa;
      padding: 50px;
    }
    fieldset {
      background: white;
      border-radius: 10px;
      width: 400px;
      padding: 25px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    input[type="submit"] {
      background-color: #28a745;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }
    input[type="submit"]:hover {
      background-color: #218838;
    }
    legend {
      text-align: center;
      font-size: 20px;
      color: #007bff;
      font-weight: bold;
      margin-bottom: 15px;
    }
    .back-login {
      text-align: center;
      margin-top: 15px;
    }
    .back-login a {
      color: #007bff;
      text-decoration: none;
    }
    .back-login a:hover {
      text-decoration: underline;
    }
    .show-pass {
      margin-bottom: 12px;
    }
  </style>
</head>
<body>
  <fieldset>
    <legend>สมัครสมาชิก</legend>
    <form method="POST" action="" onsubmit="return validatePassword();">
      <label>ชื่อ-นามสกุล:</label>
      <input type="text" name="fullname" required placeholder="กรอกชื่อ-นามสกุล">

      <label>อีเมล:</label>
      <input type="email" name="email" required placeholder="กรอกอีเมล">

      <label>รหัสผ่าน:</label>
      <input type="password" name="password" id="password" required placeholder="กรอกรหัสผ่าน">

      <label>ยืนยันรหัสผ่าน:</label>
      <input type="password" name="confirm_password" id="confirm_password" required placeholder="กรอกยืนยันรหัสผ่าน">

      <div class="show-pass">
        <input type="checkbox" id="showPassword" onclick="togglePassword()"> แสดงรหัสผ่าน
      </div>

      <input type="submit" value="สมัครสมาชิก">
    </form>
    <div class="back-login">
      <p>มีบัญชีอยู่แล้ว? <a href="form_login.php">เข้าสู่ระบบ</a></p>
    </div>
  </fieldset>

  <script>
    // ตรวจสอบรหัสผ่านให้ตรงกัน (ฝั่ง client)
    function validatePassword() {
      var pass = document.getElementById("password").value;
      var confirm = document.getElementById("confirm_password").value;
      if (pass !== confirm) {
        alert("รหัสผ่านไม่ตรงกัน กรุณากรอกใหม่อีกครั้ง");
        return false;
      }
      return true;
    }

    // ฟังก์ชันแสดง/ซ่อนรหัสผ่าน
    function togglePassword() {
      var passField = document.getElementById("password");
      var confirmField = document.getElementById("confirm_password");
      if (passField.type === "password") {
        passField.type = "text";
        confirmField.type = "text";
      } else {
        passField.type = "password";
        confirmField.type = "password";
      }
    }
  </script>
</body>
</html>
