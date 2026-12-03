<?php
// Bắt đầu hoặc tiếp tục phiên làm việc để truy cập dữ liệu trong $_SESSION.
session_start();

// Tạo danh sách sản phẩm rỗng nếu session chưa có danh sách hợp lệ.
if (!isset($_SESSION['products']) || !is_array($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Lấy thông báo process.php gửi về, sau đó xóa để thông báo chỉ hiện một lần.
$message = $_SESSION['product_message'] ?? '';
unset($_SESSION['product_message']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <!-- Khai báo mã tiếng Việt và cấu hình hiển thị trên thiết bị di động. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>

    <!-- Hiển thị thông báo thành công hoặc lỗi, nếu có. -->
    <?php if ($message !== ''): ?>
        <!-- htmlspecialchars giúp hiển thị nội dung an toàn, không thực thi HTML người dùng gửi. -->
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <!-- Gửi dữ liệu thêm sản phẩm đến process.php bằng phương thức POST. -->
    <form action="process.php" method="post">
        <!-- process.php đọc action để biết đây là thao tác thêm. -->
        <input type="hidden" name="action" value="add">

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <!-- min ngăn nhập giá âm trên giao diện; process.php vẫn cần kiểm tra lại. -->
        <input type="number" id="productPrice" name="productPrice" min="0" step="any" required>

        <button type="submit">Thêm sản phẩm</button>
    </form>

    <h2>Danh sách sản phẩm</h2>
    <!-- Nếu danh sách trong session có dữ liệu thì duyệt và hiển thị từng sản phẩm. -->
    <?php if ($_SESSION['products']): ?>
        <ul>
            <!-- $id là khóa của sản phẩm trong mảng session; $product chứa tên và giá. -->
            <?php foreach ($_SESSION['products'] as $id => $product): ?>
                <li>
                    <!-- Escape tên trước khi đưa vào HTML để hiển thị an toàn. -->
                    <?php echo htmlspecialchars((string) ($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                    -
                    <?php echo number_format((float) ($product['price'] ?? 0), 0, ',', '.'); ?> VNĐ

                    <!-- Form này gửi yêu cầu xóa kèm mã sản phẩm sang process.php. -->
                    <form action="process.php" method="post" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="productId" value="<?php echo (int) $id; ?>">
                        <button type="submit">Xóa</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <!-- Hiển thị khi session chưa có sản phẩm nào. -->
        <p>Chưa có sản phẩm nào.</p>
    <?php endif; ?>
</body>
</html>