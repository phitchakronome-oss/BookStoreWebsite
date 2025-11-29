<?php
include 'condb.php';
session_start();

// ตรวจสอบสิทธิ์
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>📬 จัดการข้อความติดต่อ | ผู้ดูแลระบบ</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">

<style>
body {
  background: linear-gradient(135deg, #E3F2FD, #F1F8E9);
  font-family: "Segoe UI", sans-serif;
}

.navbar {
  background: linear-gradient(90deg, #6c63ff, #4dabf7);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}
.navbar-brand {
  color: #fff !important;
  font-weight: 700;
}
.navbar .btn-light {
  font-weight: 500;
}

.container-box {
  background: #fff;
  margin-top: 90px;
  padding: 35px 25px;
  border-radius: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  font-weight: 700;
  color: #333;
  margin-bottom: 30px;
}

.table thead {
  background: linear-gradient(90deg, #6c63ff, #4dabf7);
  color: #fff;
}
.table tbody tr:hover {
  background-color: #f1f8ff;
}
td {
  vertical-align: middle;
}

.btn-delete {
  background: linear-gradient(90deg, #e63946, #ff6b6b);
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 14px;
  font-size: 14px;
  transition: 0.2s;
}
.btn-delete:hover {
  background: linear-gradient(90deg, #c1121f, #e63946);
  transform: scale(1.05);
}

footer {
  margin-top: 40px;
  color: #666;
  font-size: 14px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="admin.php">📚 Bookshop Admin</a>
    <div class="ml-auto">
      <a href="admin.php" class="btn btn-light btn-sm">🏠 กลับหน้าหลัก</a>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container container-box">
  <h2>📬 ข้อความติดต่อจากลูกค้า</h2>

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>ชื่อ</th>
          <th>อีเมล</th>
          <th>ข้อความ</th>
          <th>วันที่ส่ง</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$i}</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td class='text-left'>" . nl2br(htmlspecialchars($row['message'])) . "</td>
                        <td>" . htmlspecialchars($row['created_at']) . "</td>
                        <td>
                          <button class='btn-delete' onclick='confirmDelete({$row['id']})'>🗑️ ลบ</button>
                        </td>
                      </tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='6' class='text-muted'>ยังไม่มีข้อความติดต่อ</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Footer -->
<footer class="text-center">
  <p>© <?= date("Y") ?> Bookshop Admin Panel</p>
</footer>

<script>
function confirmDelete(id) {
  if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อความนี้?")) {
    window.location = "delete_contact.php?id=" + id;
  }
}
</script>

</body>
</html>
