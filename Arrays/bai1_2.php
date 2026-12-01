<?php
include 'bai1.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h1 class="fs-4 mb-4">Thêm sản phẩm</h1>

        <?php if ($thongBao !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($thongBao) ?></div>
        <?php endif; ?>
        <?php if ($loi !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($loi) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3 mb-5">
            <div class="col-12 col-md-4">
                <label for="name" class="form-label">Tên sản phẩm</label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($tenSanPham) ?>"
                    required
                >
            </div>
            <div class="col-12 col-md-3">
                <label for="price" class="form-label">Giá (đ)</label>
                <input
                    type="number"
                    class="form-control"
                    id="price"
                    name="price"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars($giaSanPham) ?>"
                    required
                >
            </div>
            <div class="col-12 col-md-5">
                <label for="image" class="form-label">URL hình ảnh</label>
                <input
                    type="url"
                    class="form-control"
                    id="image"
                    name="image"
                    value="<?= htmlspecialchars($anhSanPham) ?>"
                    placeholder="https://example.com/image.jpg"
                    required
                >
            </div>
            <div class="col-12">
                <button type="submit" name="them_san_pham" class="btn btn-primary">Thêm sản phẩm</button>
            </div>
        </form>

        <h2 class="fs-5 mb-3">Danh sách sản phẩm</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Hình ảnh</th>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col">Giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img
                                    src="<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                    style="width: 100px; height: 130px; object-fit: contain;"
                                >
                            </td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- <div class="container-fluid px-4 py-4">
        <h1 class="fs-5 fw-normal mb-4">Sản phẩm bán chạy</h1>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Hình ảnh</th>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img
                                    class="bg-light"
                                    style="width: 100px; height: 130px; object-fit: contain;"
                                    src="<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                >
                            </td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
                            <td>
                                <button class="btn btn-light border btn-sm" type="button" title="Thêm vào giỏ hàng">
                                    <i class="bi bi-cart"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div> -->

        <!-- <h2 class="fs-5 fw-normal my-4">Sản phẩm dạng card</h2>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center">
                    <div class="card h-100">
                        <img
                            class="card-img-top bg-light"
                            style="height: 330px; object-fit: contain; object-position: top;"
                            src="<?= htmlspecialchars($product['image']) ?>"
                            alt="<?= htmlspecialchars($product['name']) ?>"
                        >
                        <div class="card-body d-flex flex-column">
                            <p class="card-title"><?= htmlspecialchars($product['name']) ?></p>
                            <p class="card-text"><?= number_format($product['price'], 0, ',', '.') ?>đ</p>
                            <button class="btn btn-light border btn-sm mx-auto mt-auto" type="button" title="Thêm vào giỏ hàng">
                                <i class="bi bi-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>