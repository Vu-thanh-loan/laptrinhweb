<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ bài tập PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
            text-align: center;
            color: #333;
        }
        header {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            margin: 0;
            color: rgba(226, 85, 85, 1);
        }
        .container {
            margin-top: 40px;
        }
        .card {
            display: inline-block;
            width: 250px;
            height: 150px;
            margin: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s, background 0.3s;
            text-decoration: none;
            color: #333;
        }
        .card:hover {
            transform: translateY(-10px);
            background: #ffe0e0;
        }
        .card h2 {
            padding-top: 40px;
            font-size: 20px;
            color: #81ce0eff;
        }
    </style>
</head>
<body>

<header>
    <h1> Bài Tập PHP Cơ Bản </h1>
</header>

<div class="container">
    <a href="bai1.php" class="card">
        <h2> Bài 1<br>Hello World</h2>
    </a>
    <a href="bai2.php" class="card">
        <h2> Bài 2<br>Hiển thị bảng sách</h2>
    </a>
    <a href="bai3.php" class="card">
        <h2> Bài 3<br>Phép toán & Kiểm tra số</h2>
    </a>
</div>

</body>
</html>
