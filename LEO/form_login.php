<?php
session_start();

$hostname_surachet = "localhost";
$database_surachet = "u299560388_2568gp12";
$username_surachet = "u299560388_2568gp12";
$password_surachet = "Gp12@2478";

$surachet = mysql_pconnect($hostname_surachet, $username_surachet, $password_surachet) 
    or trigger_error(mysql_error(), E_USER_ERROR);
mysql_select_db($database_surachet, $surachet);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysql_real_escape_string($_POST['Username']);
    $pass = mysql_real_escape_string($_POST['Password']);

    $strSQL = "SELECT * FROM users WHERE email = '$email' AND password = '$pass' ";
    $objQuery = mysql_query($strSQL);
    $objResult = mysql_fetch_array($objQuery);

    if (!$objResult) {
        echo "<script>alert('อีเมลหรือรหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง');</script>";
    } else {
        $_SESSION['email'] = $objResult['email'];
        $_SESSION['fullname'] = $objResult['fullname'];
        $_SESSION['role'] = $objResult['role'];
        session_write_close();

        if ($objResult['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: show_product.php");
        }
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>เข้าสู่ระบบร้านหนังสือ</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background: url('https://images.unsplash.com/photo-1512820790803-83ca734da794') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      padding: 30px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.3);
      text-align: center;
    }

    .login-box h2 {
      margin-bottom: 20px;
      font-weight: 600;
      color: #343a40;
    }

    .form-control {
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .btn-primary {
      border-radius: 8px;
      width: 100%;
      background-color: #5A189A;
      border: none;
    }

    .btn-primary:hover {
      background-color: #3C096C;
    }

    .register-link {
      margin-top: 10px;
    }

    .register-link a {
      color: #28a745;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    .book-icon {
      font-size: 50px;
      color: #5A189A;
      margin-bottom: 10px;
    }
  </style>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
  <div class="login-box">
    <div class="book-icon">
      <i class="fas fa-book-open"></i>
    </div>
    <h2>เข้าสู่ระบบร้านหนังสือ</h2>
    <form method="POST" action="">
      <input type="text" name="Username" class="form-control" placeholder="อีเมล" required>
      <input type="password" name="Password" class="form-control" placeholder="รหัสผ่าน" required>
      <input type="submit" name="submit" value="เข้าสู่ระบบ" class="btn btn-primary">
    </form>
    <div class="register-link">
      <span>ยังไม่มีบัญชีใช่ไหม? </span>
      <a href="register.php">สมัครสมาชิก</a>
    </div>
  </div>
</body>
</html>
