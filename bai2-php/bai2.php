<?php

$perPage = 10; 
$totalItems = 100; 
$totalPages = ceil($totalItems / $perPage); 

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;


$start = ($page - 1) * $perPage + 1;
$end = min($start + $perPage - 1, $totalItems);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - Hiển thị bảng sách</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 50%;
            margin: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
            font-size: 14px;
            text-align: center;
        }
        th {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .back {
            position: fixed;
            top: 10px;
            left: 10px;
        }
        .pagination {
            margin-top: 15px;
        }
        .pagination a {
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #ccc;
            margin: 0 2px;
            color: black;
        }
        .pagination a.active {
            background-color: #333;
            color: white;
        }
    </style>
</head>
<body>

<div class="back">
    <a href="index.php"> ← Trang chủ</a>
</div>

<h2>Danh sách sách</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>

    <?php
    for ($i = $start; $i <= $end; $i++) {
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>Tensach$i</td>";
        echo "<td>Noidung$i</td>";
        echo "</tr>";
    }
    ?>
</table>

<div class="pagination">
    <?php
    for ($p = 1; $p <= $totalPages; $p++) {
        $class = ($p == $page) ? 'active' : '';
        echo "<a href='?page=$p' class='$class'>$p</a>";
    }
    ?>
</div>

</body>
</html>
