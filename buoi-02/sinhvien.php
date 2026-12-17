<?php

// 1. Tạo mảng 5 sinh viên 
$students = [
    ['name' => 'Nguyễn Thị Thu Hiền', 'class' => 'CNTT1', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
    ['name' => 'Trần Minh Đức',       'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.5],
    ['name' => 'Lê Thị Nhung',        'class' => 'CNTT2', 'a11' => 5.5, 'a12' => 6.0, 'a2' => 5.0],
    ['name' => 'Phạm Hoàng Nam',      'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.5],
    ['name' => 'Vũ Thu Trang',        'class' => 'CNTT3', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 8.0]
];

function tinhDiemTongKet($a11, $a12, $a2) {
    $tongKet = $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
    return round($tongKet, 2); 
}

function phanLoai($diemTongKet) {
    if ($diemTongKet >= 8) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

$errors = [];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $a11   = trim($_POST['a11'] ?? '');
    $a12   = trim($_POST['a12'] ?? '');
    $a2    = trim($_POST['a2'] ?? '');

    if ($name === '') {
        $errors[] = "Vui lòng nhập tên sinh viên.";
    }
    if ($class === '') {
        $errors[] = "Vui lòng nhập lớp.";
    }

    if ($a11 === '' || !is_numeric($a11) || $a11 < 0 || $a11 > 10) {
        $errors[] = "Điểm A11 phải là số từ 0 đến 10.";
    }
    if ($a12 === '' || !is_numeric($a12) || $a12 < 0 || $a12 > 10) {
        $errors[] = "Điểm A12 phải là số từ 0 đến 10.";
    }
    if ($a2 === '' || !is_numeric($a2) || $a2 < 0 || $a2 > 10) {
        $errors[] = "Điểm A2 phải là số từ 0 đến 10.";
    }

    if (empty($errors)) {
        $tongKet = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $xepLoai = phanLoai($tongKet);

        $result = [
            'name'    => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            'tongKet' => $tongKet,
            'xepLoai' => $xepLoai
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
</head>
<body>
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>STT</th>
            <th>Tên sinh viên</th>
            <th>Lớp</th>
            <th>A11 (30%)</th>
            <th>A12 (30%)</th>
            <th>A2 (40%)</th>
            <th>Điểm tổng kết</th>
            <th>Phân loại</th>
        </tr>
        <?php foreach ($students as $index => $sv): ?>
            <?php
                $tk = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']);
                $loai = phanLoai($tk);
            ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $sv['name'] ?></td>
                <td><?= $sv['class'] ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><?= $tk ?></td>
                <td><?= $loai ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <form method="POST" action="">
        <p>
            <label>Tên sinh viên:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </p>
        <p>
            <label>Lớp:</label><br>
            <input type="text" name="class" value="<?= htmlspecialchars($_POST['class'] ?? '') ?>">
        </p>
        <p>
            <label>Điểm A11 (30%):</label><br>
            <input type="number" step="0.1" name="a11" value="<?= htmlspecialchars($_POST['a11'] ?? '') ?>">
        </p>
        <p>
            <label>Điểm A12 (30%):</label><br>
            <input type="number" step="0.1" name="a12" value="<?= htmlspecialchars($_POST['a12'] ?? '') ?>">
        </p>
        <p>
            <label>Điểm A2 (40%):</label><br>
            <input type="number" step="0.1" name="a2" value="<?= htmlspecialchars($_POST['a2'] ?? '') ?>">
        </p>
        <button type="submit">Tính điểm</button>
    </form>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= $err ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($result !== null): ?>
        <div style="color: green;">
            <h3>Kết quả sinh viên vừa nhập:</h3>
            <p><strong>Tên sinh viên:</strong> <?= $result['name'] ?></p>
            <p><strong>Điểm tổng kết:</strong> <?= $result['tongKet'] ?></p>
            <p><strong>Phân loại:</strong> <?= $result['xepLoai'] ?></p>
        </div>
    <?php endif; ?>
</body>
</html>