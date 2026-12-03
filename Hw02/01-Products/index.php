<?php

// Đường dẫn file JSON
$file = __DIR__ . '/products.json';

// Đọc dữ liệu từ file JSON
$products = json_decode(file_get_contents($file), true);

if (!is_array($products)) {
    $products = [];
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>

    <style>

        .list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 30px auto;
            max-width: 1400px;
        }

        .item {
            width: 280px;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .item img {
            width: 100%;
            height: 380px;
            object-fit: cover;
        }

        .item .name {
            margin: 12px 0 6px;
            font-size: 20px;
        }

        .item .price {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .item button {
            padding: 8px 18px;
            font-size: 18px;
        }

        .h1 {
            text-align: center;
            margin-top: 100px;
            font-size: 50px;
        }

    </style>

</head>

<body>

    <h3 class="h1">Sản phẩm bán chạy</h3>


    <div class="list">

        <?php foreach ($products as $k): ?>

            <div class="item">

                <img
                    src="images/<?= htmlspecialchars($k['image']) ?>"
                    alt="<?= htmlspecialchars($k['name']) ?>"
                >

                <div class="name">
                    <?= htmlspecialchars($k['name']) ?>
                </div>

                <div class="price">
                    <?= number_format($k['price']) ?>đ
                </div>

                <button>Đặt hàng</button>

            </div>

        <?php endforeach; ?>

    </div>


    <p style="text-align: center; margin-top: 30px;">
        <a href="admin.php">Quản lý sản phẩm</a>
    </p>

</body>

</html>