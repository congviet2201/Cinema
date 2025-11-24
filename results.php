<?php require_once 'CinemaClasses.php'; ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Suất Chiếu</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .ticket-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Trang trí cho Standard */
        .standard {
            border-top: 8px solid #3498db;
        }

        .standard h3 {
            color: #3498db;
        }

        /* Trang trí cho VIP */
        .vip {
            border-top: 8px solid #f1c40f;
            background: linear-gradient(to bottom right, #fff, #fffbf0);
        }

        .vip h3 {
            color: #d4ac0d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p {
            margin: 10px 0;
            border-bottom: 1px dashed #eee;
            padding-bottom: 5px;
            color: #555;
        }

        .revenue-box {
            margin-top: 20px;
            background: #222;
            color: #0f0;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #888;
        }
    </style>
</head>

<body>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lấy dữ liệu chung
        $type = $_POST['showType'];
        $name = $_POST['movieName'];
        $time = $_POST['startTime'];
        $price = $_POST['basePrice'];
        $seats = $_POST['seats'];
        $sold = $_POST['soldTickets'];

        $showtime = null;

        // 1. Khởi tạo đối tượng (Polymorphism)
        if ($type == 'standard') {
            $hasCombo = $_POST['hasCombo'];
            $comboPrice = $_POST['comboPrice'];
            $isDiscount = $_POST['isDiscount'];

            $showtime = new StandardShowtime($name, $time, $price, $seats, $hasCombo, $comboPrice, $isDiscount);
        } elseif ($type == 'vip') {
            $fee = $_POST['serviceFee'];
            $drink = $_POST['welcomeDrink'];
            $massage = $_POST['massageChair'];

            $showtime = new VIPShowtime($name, $time, $price, $seats, $fee, $drink, $massage);
        }

        // 2. Hiển thị kết quả
        if ($showtime) {
            // Thực hiện đặt vé (giả lập)
            $showtime->bookSeat($sold);

            // Hiển thị thông tin (Polymorphism)
            $showtime->showDetails();

            // Tính doanh thu (Polymorphism)
            $revenue = $showtime->calculateRevenue($sold);

            echo "<div class='revenue-box'>";
            echo "TỔNG DOANH THU ($sold vé):<br>";
            echo number_format($revenue) . " VNĐ";
            echo "</div>";
        }
    }
    ?>

</body>

</html>