<?php
session_start();

// 1. Tạo mảng danh sách sản phẩm
$products = [
    [
        "name" => "Áo thun local brand",
        "price" => 150000,
        "image" => "https://product.hstatic.net/1000357687/product/2_5acf9d7811124ff896178b263da1ecc6_master.png"
    ],
    [
        "name" => "Áo thun polo",
        "price" => 350000,
        "image" => "https://bizweb.dktcdn.net/100/287/440/products/ao-thun-local-brand-dep-mau-den-1.jpg?v=1648723476070"
    ],
    [
        "name" => "Áo thun đen",
        "price" => 520000,
        "image" => "https://bizweb.dktcdn.net/thumb/large/100/348/395/products/ao-thun-den-in-hoa-tiet-local-brand-ontop-6.jpg?v=1730453674847"
    ]
];

// 2. Lưu mảng vào Session
$_SESSION["products"] = $products;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 220px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }
        .card h3 {
            font-size: 16px;
            margin: 12px 0 8px;
            color: #222;
        }
        .card .price {
            color: #e53935;
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>
<body>

    <h2>DANH SÁCH SẢN PHẨM</h2>

    <?php if (isset($_SESSION["products"])): ?>
        <div class="product-list">
            <?php foreach ($_SESSION["products"] as $item): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($item["image"]); ?>" alt="<?php echo htmlspecialchars($item["name"]); ?>">
                    <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
                    <p class="price"><?php echo number_format($item["price"], 0, ",", "."); ?> VNĐ</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center;">Chưa có sản phẩm nào trong danh sách.</p>
    <?php endif; ?>

</body>
</html>