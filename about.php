<?php
$name = "Nguyễn Thị Thu Hiền";
$info = "Sinh viên năm 2 ngành Công nghệ thông tin - Trường Đại học Thủ đô Hà Nội";
$goal = "Định hướng Lập trình Web và Business Analyst (BA)";

$projects = [
    "Website Tin tức / Blog Có Trang Quản Trị (Dự án nhóm - Lập trình Web)",
    "Ứng dụng Quản lý Hồ sơ Học bổng (Java Swing & SQL Server)",
    "Hệ thống Quản lý Bán hàng Hoa quả Hữu cơ (MySQL & Access)",
    "Ứng dụng Quản lý Chuyến xe (C++ - Cấu trúc dữ liệu & Giải thuật)"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?= $name ?></title>
</head>
<body>
    <h1><?= $name ?></h1>
    <p><strong>Học vấn:</strong> <?= $info ?></p>
    <p><strong>Định hướng:</strong> <?= $goal ?></p>

    <h2>Các dự án đã thực hiện</h2>
    <ul>
        <?php foreach ($projects as $item): ?>
            <li><?= $item ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>