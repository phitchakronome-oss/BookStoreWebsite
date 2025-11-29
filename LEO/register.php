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

    if ($password !== $confirm) {
        echo "<script>alert('รหัสผ่านไม่ตรงกัน กรุณากรอกใหม่'); window.history.back();</script>";
        exit();
    }

    $checkSQL = "SELECT * FROM users WHERE email = '$email'";
    $result = mysql_query($checkSQL);
    if (mysql_num_rows($result) > 0) {
        echo "<script>alert('อีเมลนี้มีอยู่แล้ว กรุณาใช้อีเมลอื่น');</script>";
    } else {
        // รหัสผ่านยังไม่เข้ารหัส (แนะนำให้ใช้ password_hash() ในเวอร์ชันใหม่)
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
  <title>สมัครสมาชิก | ร้านหนังสือ</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .register-box {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      padding: 30px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .register-box h2 {
      font-weight: 600;
      color: #343a40;
      margin-bottom: 20px;
      text-align: center;
    }

    .form-control {
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .btn-success {
      border-radius: 8px;
      width: 100%;
      font-weight: bold;
    }

    .back-login {
      text-align: center;
      margin-top: 15px;
    }

    .back-login a {
      color: #007bff;
      text-decoration: none;
      font-weight: 500;
    }

    .back-login a:hover {
      text-decoration: underline;
    }

    .book-icon {
      font-size: 50px;
      color: #28a745;
      margin-bottom: 10px;
      text-align: center;
    }

    .show-pass {
      margin-top: -10px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <div class="book-icon">
      <i class="fas fa-book-reader"></i>
    </div>
    <h2>สมัครสมาชิกร้านหนังสือ</h2>
    <form method="POST" action="" onsubmit="return validatePassword();">
      <input type="text" name="fullname" class="form-control" placeholder="ชื่อ-นามสกุล" required>
      <input type="email" name="email" class="form-control" placeholder="อีเมล" required>
      <input type="password" name="password" id="password" class="form-control" placeholder="รหัสผ่าน" required>
      <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="ยืนยันรหัสผ่าน" required>

      <div class="form-check show-pass">
        <input type="checkbox" class="form-check-input" id="showPassword" onclick="togglePassword()">
        <label class="form-check-label" for="showPassword">แสดงรหัสผ่าน</label>
      </div>

      <input type="submit" value="สมัครสมาชิก" class="btn btn-success">
    </form>
    <div class="back-login">
      <p>มีบัญชีอยู่แล้ว? <a href="form_login.php">เข้าสู่ระบบ</a></p>
    </div>
  </div>

  <script>
    function validatePassword() {
      var pass = document.getElementById("password").value;
      var confirm = document.getElementById("confirm_password").value;
      if (pass !== confirm) {
        alert("รหัสผ่านไม่ตรงกัน กรุณากรอกใหม่อีกครั้ง");
        return false;
      }
      return true;
    }

    function togglePassword() {
      var passField = document.getElementById("password");
      var confirmField = document.getElementById("confirm_password");
      var type = passField.type === "password" ? "text" : "password";
      passField.type = confirmField.type = type;
    }
  </script>
</body>
</html>
