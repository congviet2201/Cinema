<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Hệ Thống Quản Lý Rạp Phim</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #222;
            color: #fff;
            padding: 20px;
        }

        form {
            background: #333;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #e50914;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 4px;
        }

        button {
            width: 100%;
            background: #e50914;
            color: white;
            padding: 12px;
            margin-top: 25px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #b20710;
        }

        .hidden-field {
            display: none;
            background: #444;
            padding: 15px;
            margin-top: 10px;
            border-radius: 5px;
            border-left: 4px solid #e50914;
        }
    </style>
</head>

<body>

    <form action="results.php" method="POST">
        <h2>TẠO SUẤT CHIẾU MỚI</h2>

        <label>Chọn Loại Phòng Chiếu:</label>
        <select name="showType" id="showType" onchange="toggleFields()" required>
            <option value="">-- Vui lòng chọn --</option>
            <option value="standard">Phòng Chiếu Thường (2D Standard)</option>
            <option value="vip">Phòng Chiếu VIP (Gold Class)</option>
        </select>

        <!-- THÔNG TIN CHUNG -->
        <label>Tên Phim:</label>
        <input type="text" name="movieName" required placeholder="Ví dụ: Đào, Phở và Piano">

        <label>Giờ Chiếu:</label>
        <input type="time" name="startTime" required>

        <label>Giá Vé Cơ Bản (VNĐ):</label>
        <input type="number" name="basePrice" required>

        <label>Tổng Số Ghế:</label>
        <input type="number" name="seats" value="100" required>

        <label>Số Vé Đã Bán (Để tính doanh thu):</label>
        <input type="number" name="soldTickets" required>

        <!-- RIÊNG CHO STANDARD -->
        <div id="standardField" class="hidden-field">
            <label>Có Kèm Combo Bỏng Nước?</label>
            <select name="hasCombo">
                <option value="0">Không</option>
                <option value="1">Có</option>
            </select>

            <label>Giá Combo (VNĐ):</label>
            <input type="number" name="comboPrice" value="0">

            <label>Ngày Giảm Giá (Discount Day)?</label>
            <select name="isDiscount">
                <option value="0">Không</option>
                <option value="1">Có (Giảm 20%)</option>
            </select>
        </div>

        <!-- RIÊNG CHO VIP -->
        <div id="vipField" class="hidden-field">
            <label>Phí Phục Vụ (Service Fee):</label>
            <input type="number" name="serviceFee">

            <label> Đồ Uống Chào Mừng:</label>
            <input type="text" name="welcomeDrink" placeholder="Vang đỏ / Cocktail...">

            <label>Có Ghế Massage?</label>
            <select name="massageChair">
                <option value="1">Có</option>
                <option value="0">Không</option>
            </select>
        </div>

        <button type="submit">Xác Nhận & Tính Doanh Thu</button>
    </form>

    <script>
        function toggleFields() {
            var type = document.getElementById('showType').value;
            document.getElementById('standardField').style.display = (type === 'standard') ? 'block' : 'none';
            document.getElementById('vipField').style.display = (type === 'vip') ? 'block' : 'none';
        }
    </script>
</body>

</html>