<?php
session_start();

$hostname_surachet = "localhost";
$database_surachet = "u299560388_2568gp12";
$username_surachet = "u299560388_2568gp12";
$password_surachet = "Gp12@2478";

// เชื่อมต่อฐานข้อมูล
$surachet = mysql_pconnect($hostname_surachet, $username_surachet, $password_surachet) 
    or trigger_error(mysql_error(), E_USER_ERROR);
mysql_select_db($database_surachet, $surachet);

// ตรวจสอบเมื่อกดปุ่ม Submit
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
        $_SESSION['password'] = $objResult['password'];
        session_write_close();

        header("Location: master.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>เข้าสู่ระบบ</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 50px;
    }
    fieldset {
      background: white;
      border-radius: 10px;
      width: 400px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    input[type="submit"], .register-btn {
      padding: 6px 20px;
      margin-top: 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    input[type="submit"] {
      background-color: #007BFF;
      color: white;
    }
    .register-btn {
      background-color: #28a745;
      color: white;
      text-decoration: none;
      display: inline-block;
    }
    .register-btn:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>
  <center>
    <form method="POST" action="">
      <fieldset>
        <legend><font color="#0000FF"><b>ล็อกอินเข้าสู่ระบบ</b></font></legend>
        <table width="100%" border="0" cellpadding="5" cellspacing="0">
          <tr>
            <td>อีเมล</td>
            <td><input type="text" name="Username" placeholder="กรอกอีเมล" required></td>
          </tr>
          <tr>
            <td>รหัสผ่าน</td>
            <td><input type="password" name="Password" placeholder="กรอกรหัสผ่าน" required></td>
          </tr>
          <tr>
            <td colspan="2" align="center">
              <input type="submit" name="submit" value="เข้าสู่ระบบ">
              <a href="register.php" class="register-btn">สมัครสมาชิก</a>
            </td>
          </tr>
        </table>
      </fieldset>
    </form>
  </center>
</body>
</html>
