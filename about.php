<?php
$profile = [
    'full_name' => 'Nguyễn Thị Thu Hiền',
    'role' => 'Sinh viên năm 2 ngành Công nghệ thông tin',
    'school' => 'Trường Đại học Thủ đô Hà Nội',
    'location' => 'Hà Nội, Việt Nam',
    'career_goal' => 'Định hướng phát triển trong lĩnh vực Lập trình Web và Business Analyst (BA)',
    'intro' => 'Mình thích học tập và thực hành theo hướng rõ ràng, làm từng bước chắc chắn và ưu tiên làm việc vào buổi tối để tập trung tốt nhất.'
];

$projects = [
    [
        'title' => 'Hệ thống Tin tức / Blog Có Trang Quản Trị (Dự án nhóm - Lập trình Web)',
        'tech' => 'PHP 8.x, MySQL (MariaDB), HTML, CSS, JavaScript',
        'description' => 'Xây dựng website tin tức/blog có khu vực quản trị, quản lý bài viết, danh mục và nội dung hiển thị cho người dùng.'
    ],
    [
        'title' => 'Ứng dụng Quản lý Hồ sơ Học bổng',
        'tech' => 'Java Swing, SQL Server, mô hình DAO',
        'description' => 'Ứng dụng desktop quản lý hồ sơ học bổng theo sinh viên, khoa, loại học bổng và đợt xét.'
    ],
    [
        'title' => 'Hệ thống Quản lý Bán hàng Hoa quả Hữu cơ',
        'tech' => 'MySQL Workbench, Microsoft Access (3NF/BCNF)',
        'description' => 'Thiết kế cơ sở dữ liệu quan hệ 14 bảng chuẩn hóa 3NF/BCNF, xây dựng truy vấn, biểu mẫu và tài liệu mô tả.'
    ],
    [
        'title' => 'Ứng dụng Quản lý Chuyến xe (Cấu trúc dữ liệu & Giải thuật)',
        'tech' => 'C++',
        'description' => 'Chương trình console cài đặt danh sách liên kết đơn, hàng đợi, ngăn xếp, cây tìm kiếm nhị phân và thuật toán Kruskal tìm cây khung nhỏ nhất.'
    ]
];

$lab_sessions = [
    'buoi-01' => 'Làm quen môi trường XAMPP, PHP, MySQL và Git/GitHub',
    'buoi-02' => 'Cơ bản về PHP, biến, biểu thức và cấu trúc điều khiển',
    'buoi-03' => 'Mảng, hàm và xử lý dữ liệu biểu mẫu (GET/POST)',
    'buoi-04' => 'Làm việc với session, cookie và tổ chức file PHP',
    'buoi-05' => 'Kết nối PHP với MySQL và thao tác CRUD cơ bản',
    'buoi-06' => 'Xử lý truy vấn, tìm kiếm, phân trang và ràng buộc dữ liệu',
    'buoi-07' => 'Tổ chức giao diện, bảo mật đầu vào và kiểm thử chức năng',
    'buoi-08' => 'Tích hợp AJAX / Fetch và tối ưu trải nghiệm người dùng',
    'buoi-09' => 'Hoàn thiện, kiểm thử tổng hợp và triển khai mã nguồn'
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - <?= e($profile['full_name']) ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            line-height: 1.6;
        }
        .container {
            max-width: 900px;
            margin: 36px auto;
            padding: 0 16px;
        }
        .header {
            background: #1e3a8a;
            color: #ffffff;
            padding: 24px 28px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 6px;
            font-size: 28px;
        }
        .header p {
            margin: 0;
            color: #dbeafe;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 18px;
        }
        .card h2 {
            margin: 0 0 14px;
            font-size: 20px;
            color: #1e3a8a;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }
        .info-row {
            margin-bottom: 8px;
        }
        .project-item {
            padding: 14px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
            margin-bottom: 12px;
        }
        .project-item:last-child {
            margin-bottom: 0;
        }
        .project-item h3 {
            margin: 0 0 6px;
            font-size: 17px;
            color: #111827;
        }
        .tech {
            font-size: 14px;
            color: #374151;
            margin-bottom: 6px;
        }
        ul.session-list {
            margin: 0;
            padding-left: 20px;
        }
        ul.session-list li {
            margin-bottom: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?= e($profile['full_name']) ?></h1>
            <p><?= e($profile['role']) ?> — <?= e($profile['school']) ?></p>
        </div>

        <div class="card">
            <h2>Thông tin cá nhân</h2>
            <div class="info-row"><strong>Họ và tên:</strong> <?= e($profile['full_name']) ?></div>
            <div class="info-row"><strong>Học vấn:</strong> <?= e($profile['role']) ?> tại <?= e($profile['school']) ?></div>
            <div class="info-row"><strong>Khu vực:</strong> <?= e($profile['location']) ?></div>
            <div class="info-row"><strong>Định hướng:</strong> <?= e($profile['career_goal']) ?></div>
            <div class="info-row"><strong>Giới thiệu:</strong> <?= e($profile['intro']) ?></div>
        </div>

        <div class="card">
            <h2>Các dự án đã thực hiện</h2>
            <?php foreach ($projects as $project): ?>
                <div class="project-item">
                    <h3><?= e($project['title']) ?></h3>
                    <div class="tech"><strong>Công nghệ:</strong> <?= e($project['tech']) ?></div>
                    <div><?= e($project['description']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h2>Danh mục 9 buổi thực hành Lập trình Web</h2>
            <ul class="session-list">
                <?php foreach ($lab_sessions as $folder => $topic): ?>
                    <li><strong><?= e($folder) ?>:</strong> <?= e($topic) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</body>
</html>