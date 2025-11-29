<?php
session_start();
include 'condb.php';

if (!isset($_SESSION["intLine"])) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า'); window.location='show_product.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <title>🛍️ ตะกร้าสินค้า | Bookshop</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
            font-family: "Prompt", sans-serif;
        }
        h3 {
            color: #00796b;
            font-weight: 700;
            border-bottom: 3px solid #80cbc4;
            display: inline-block;
            padding-bottom: 8px;
            animation: fadeInDown 0.8s ease;
        }
        .card {
            border: none;
            border-radius: 16px;
            background: #ffffffee;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            animation: fadeInUp 0.8s ease;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .table {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(90deg, #009688, #4db6ac);
            color: #fff;
            text-transform: uppercase;
        }
        .table tbody tr:hover {
            background-color: #f1f8e9;
            transition: 0.3s;
        }
        table img {
            border-radius: 12px;
            border: 2px solid #e0f2f1;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .btn-circle {
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            transition: all 0.2s;
        }
        .btn-circle:hover {
            transform: scale(1.1);
        }
        .btn-success {
            background: linear-gradient(90deg, #43a047, #66bb6a);
            border: none;
            font-weight: 600;
            color: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        .btn-success:hover {
            background: linear-gradient(90deg, #388e3c, #43a047);
            transform: translateY(-2px);
        }
        .btn-outline-primary {
            border: 2px solid #42a5f5;
            color: #1e88e5;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-outline-primary:hover {
            background: #42a5f5;
            color: white;
            transform: translateY(-2px);
        }
        .btn-warning {
            background: linear-gradient(90deg, #ffb300, #ffca28);
            border: none;
            color: #333;
            font-weight: 600;
        }
        .summary-card {
            border-radius: 14px;
            background: linear-gradient(90deg, #c8e6c9, #b2dfdb);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <br><br>
    <h3 class="mb-4 text-center">🛒 ตะกร้าสินค้าของคุณ</h3>
    <form method="POST" action="">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>ลำดับ</th>
                            <th>รูปสินค้า</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา (บาท)</th>
                            <th>จำนวน</th>
                            <th>ราคารวม (บาท)</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sumPrice = 0;
                        $m = 1;
                        for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
                            if (!empty($_SESSION["strProductID"][$i])) {
                                $sql1 = "SELECT * FROM product WHERE pro_id = '" . $_SESSION["strProductID"][$i] . "'";
                                $result1 = mysqli_query($db, $sql1);
                                $row_pro = mysqli_fetch_array($result1);
                                $qty = $_SESSION["strQty"][$i];
                                $price = $row_pro['price'];
                                $sum = $qty * $price;
                                $sumPrice += $sum;
                        ?>
                            <tr>
                                <td><?= $m ?></td>
                                <td><img src="img/<?= htmlspecialchars($row_pro['image']) ?>" width="75" height="75"></td>
                                <td class="fw-semibold text-secondary"><?= htmlspecialchars($row_pro['pro_name']) ?></td>
                                <td><?= number_format($price, 2) ?></td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center">
                                        <a href="order.php?line=<?= $i ?>&action=minus" class="btn btn-sm btn-warning btn-circle">–</a>
                                        <span class="fw-bold mx-2"><?= $qty ?></span>
                                        <a href="order.php?line=<?= $i ?>&action=plus" class="btn btn-sm btn-success btn-circle">+</a>
                                    </div>
                                </td>
                                <td class="fw-bold text-success"><?= number_format($sum, 2) ?></td>
                                <td><a href="del.php?Line=<?= $i ?>"><img src="img/del.jpg" width="26"></a></td>
                            </tr>
                        <?php
                                $m++;
                            }
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-bold">รวมทั้งหมด</td>
                            <td class="text-success fw-bold"><?= number_format($sumPrice, 2) ?> บาท</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="card summary-card mt-4 p-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div class="mb-3 mb-md-0">
                            <h5 class="text-dark fw-bold mb-0">💰 ยอดสุทธิ: <?= number_format($sumPrice, 2) ?> บาท</h5>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="All.php" class="btn btn-outline-primary">➕ เลือกสินค้าเพิ่ม</a>
                            <?php if(isset($_SESSION['fullname'])) { ?>
                                <a href="QR_code.php" class="btn btn-success px-4">✅ ยืนยันการสั่งซื้อ</a>
                            <?php } else { ?>
                                <a href="form_login.php" class="btn btn-warning px-4">🔑 เข้าสู่ระบบก่อนสั่งซื้อ</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
</body>
</html>
