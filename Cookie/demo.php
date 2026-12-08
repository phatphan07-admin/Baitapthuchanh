<?php
$customerName = $_COOKIE['customer_name'] ?? '';
$customerEmail = $_COOKIE['customer_email'] ?? '';
$customerAddress = $_COOKIE['customer_address'] ?? '';

if (!is_string($customerName)) {
    $customerName = '';
}
if (!is_string($customerEmail)) {
    $customerEmail = '';
}
if (!is_string($customerAddress)) {
    $customerAddress = '';
}

$hasCustomer = $customerName !== '' || $customerEmail !== '' || $customerAddress !== '';
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin khách hàng</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 8% 8%, #dcecff 0, transparent 30%),
                        radial-gradient(circle at 90% 90%, #e6e3ff 0, transparent 32%),
                        #f5f7fb;
        }

        .app-card {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1rem 2.5rem rgba(30, 45, 80, 0.09);
        }

        .profile-heading {
            background: linear-gradient(120deg, #6254d9, #8779f4);
        }
    </style>
</head>
<body>
    <main class="container py-5">
        <header class="text-center mb-5">
            <h1 class="display-5 fw-bold text-dark">Thông tin khách hàng</h1>

        </header>

        <div class="row g-4 justify-content-center align-items-stretch">
            <section class="col-lg-7">
                <div class="card app-card h-100">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-2">Thông tin khách hàng</h2>

                        <?php if ($status === 'saved'): ?>
                            <div class="alert alert-success" role="alert">Đã lưu thông tin vào cookie.</div>
                        <?php elseif ($status === 'cleared'): ?>
                            <div class="alert alert-success" role="alert">Đã xóa thông tin cookie.</div>
                        <?php elseif ($status === 'invalid'): ?>
                            <div class="alert alert-danger" role="alert">
                                Vui lòng nhập đủ thông tin và địa chỉ email hợp lệ.
                            </div>
                        <?php endif; ?>

                        <form action="cookie_doc.php" method="post">
                            <input type="hidden" name="action" value="save">

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="fullname">Full name</label>
                                <input
                                    class="form-control form-control-lg"
                                    type="text"
                                    id="fullname"
                                    name="fullname"
                                    value="<?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="Ví dụ: Nguyễn Văn An"
                                    autocomplete="name"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="email">Email</label>
                                <input
                                    class="form-control form-control-lg"
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?php echo htmlspecialchars($customerEmail, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="ban@example.com"
                                    autocomplete="email"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="address">Address</label>
                                <input
                                    class="form-control form-control-lg"
                                    type="text"
                                    id="address"
                                    name="address"
                                    value="<?php echo htmlspecialchars($customerAddress, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="Quận, thành phố"
                                    autocomplete="street-address"
                                    required
                                >
                            </div>

                            <button class="btn btn-primary btn-lg w-100" type="submit">Lưu thông tin</button>
                        </form>
                    </div>
                </div>
            </section>

            <section class="col-lg-5">
                <div class="card app-card h-100 overflow-hidden">
                    <div class="profile-heading text-white p-4">
                        <h2 class="h5 fw-bold mb-1">Thông tin khách hàng</h2>
                    </div>

                    <?php if ($hasCustomer): ?>
                        <div class="list-group list-group-flush px-4">
                            <div class="list-group-item px-0 py-3">
                                <span class="d-block small text-uppercase text-secondary fw-semibold mb-1">Họ và tên</span>
                                <span class="text-break"><?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="list-group-item px-0 py-3">
                                <span class="d-block small text-uppercase text-secondary fw-semibold mb-1">Email</span>
                                <span class="text-break"><?php echo htmlspecialchars($customerEmail, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="list-group-item px-0 py-3">
                                <span class="d-block small text-uppercase text-secondary fw-semibold mb-1">Địa chỉ</span>
                                <span class="text-break"><?php echo htmlspecialchars($customerAddress, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <form action="cookie_doc.php" method="post">
                                <input type="hidden" name="action" value="clear">
                                <button class="btn btn-outline-secondary" type="submit">Xóa cookie</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="card-body d-flex align-items-center text-center text-secondary">
                            <p class="mb-0">Chưa có thông tin được lưu. Điền biểu mẫu để tạo cookie.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
