<?php
require_once __DIR__ . '/Xuly.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Giaodien.php');
    exit;
}

$postedName = $_POST['name'] ?? '';
$postedAge = $_POST['age'] ?? '';
$name = is_string($postedName) ? trim($postedName) : '';
$age = is_string($postedAge) ? filter_var($postedAge, FILTER_VALIDATE_INT) : false;
$error = $name === '' || $age === false || $age < 0;

if (!$error) {
    $student = new Student($name, $age);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả - Thông tin sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container mt-5">
        <h2 class="text-center text-info mb-4">Kết quả thông tin sinh viên</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                Vui lòng nhập tên và tuổi hợp lệ.
            </div>
        <?php else: ?>
            <?php $student->showInfo(); ?>
        <?php endif; ?>
        <a href="Giaodien.php" class="btn btn-secondary mt-3">Nhập lại</a>
    </main>
</body>
</html>
