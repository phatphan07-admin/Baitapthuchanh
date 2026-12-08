<?php
// Chỉ xử lý dữ liệu gửi từ các form trong demo.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: demo.php');
    exit;
}

$action = $_POST['action'] ?? '';
$secureCookie = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

// Dùng cùng đường dẫn khi tạo và xóa cookie để trình duyệt nhận diện đúng cookie.
$cookieOptions = [
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
];

if ($action === 'save') {
    // Chỉ nhận dữ liệu dạng chuỗi và bỏ khoảng trắng thừa ở đầu/cuối.
    $fullnameInput = $_POST['fullname'] ?? '';
    $emailInput = $_POST['email'] ?? '';
    $addressInput = $_POST['address'] ?? '';
    $fullname = is_string($fullnameInput) ? trim($fullnameInput) : '';
    $email = is_string($emailInput) ? trim($emailInput) : '';
    $address = is_string($addressInput) ? trim($addressInput) : '';

    // Kiểm tra dữ liệu ở phía máy chủ trước khi tạo cookie.
    if (
        $fullname === ''
        || $address === ''
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    ) {
        header('Location: demo.php?status=invalid');
        exit;
    }

    // Lưu từng trường thành một cookie riêng, có hiệu lực trong một giờ.
    $expires = time() + 3600;
    setcookie('customer_name', $fullname, $cookieOptions + ['expires' => $expires]);
    setcookie('customer_email', $email, $cookieOptions + ['expires' => $expires]);
    setcookie('customer_address', $address, $cookieOptions + ['expires' => $expires]);

    // Chuyển hướng để trình duyệt gửi cookie mới trong request tiếp theo.
    header('Location: demo.php?status=saved');
    exit;
}

if ($action === 'clear') {
    // Cho cookie hết hạn để trình duyệt xóa thông tin đã lưu.
    $expiredOptions = $cookieOptions + ['expires' => time() - 3600];
    setcookie('customer_name', '', $expiredOptions);
    setcookie('customer_email', '', $expiredOptions);
    setcookie('customer_address', '', $expiredOptions);

    header('Location: demo.php?status=cleared');
    exit;
}

// Báo trạng thái không hợp lệ nếu form không gửi hành động được hỗ trợ.
header('Location: demo.php?status=invalid');
exit;
