<?php
// Mở session để đọc và thay đổi dữ liệu sản phẩm của người dùng.
session_start();

// Khởi tạo danh sách nếu session chưa có hoặc dữ liệu không phải mảng.
if (!isset($_SESSION['products']) || !is_array($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// File này chỉ xử lý dữ liệu gửi bằng POST; truy cập trực tiếp thì quay về trang danh sách.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Đọc hành động do form gửi lên: "add" để thêm hoặc "delete" để xóa.
$action = $_POST['action'] ?? '';

if ($action === 'add') {
    // Lấy tên và giá từ các ô nhập trong form.
    $nameInput = $_POST['productName'] ?? '';
    $priceInput = $_POST['productPrice'] ?? '';

    // Bỏ khoảng trắng thừa; chỉ nhận dữ liệu dạng chuỗi để tránh dữ liệu sai định dạng.
    $name = is_string($nameInput) ? trim($nameInput) : '';
    $price = is_string($priceInput) ? trim($priceInput) : '';

    // Kiểm tra dữ liệu ở phía máy chủ, không chỉ dựa vào thuộc tính required của HTML.
    if ($name === '' || !is_numeric($price) || (float) $price < 0) {
        // Lưu thông báo vào session để index.php hiển thị sau khi chuyển trang.
        $_SESSION['product_message'] = 'Vui lòng nhập tên sản phẩm và giá hợp lệ không âm.';
    } else {
        // Thêm sản phẩm vào cuối danh sách trong session.
        $_SESSION['products'][] = [
            'name' => $name,
            'price' => $price,
        ];
        $_SESSION['product_message'] = 'Đã thêm sản phẩm.';
    }
} elseif ($action === 'delete') {
    // Lấy mã sản phẩm (khóa trong mảng session) và kiểm tra đó là số nguyên.
    $productId = filter_var($_POST['productId'] ?? '', FILTER_VALIDATE_INT);

    // Chỉ xóa nếu mã hợp lệ và sản phẩm đó đang tồn tại.
    if ($productId !== false && array_key_exists($productId, $_SESSION['products'])) {
        // Xóa phần tử theo mã; các phần tử khác trong danh sách không bị ảnh hưởng.
        unset($_SESSION['products'][$productId]);
        $_SESSION['product_message'] = 'Đã xóa sản phẩm.';
    } else {
        $_SESSION['product_message'] = 'Không tìm thấy sản phẩm cần xóa.';
    }
} else {
    // Báo lỗi nếu form gửi action khác "add" hoặc "delete".
    $_SESSION['product_message'] = 'Thao tác không hợp lệ.';
}

// Quay lại trang danh sách; index.php sẽ đọc và hiển thị thông báo trong session.
header('Location: index.php');
exit;
?>