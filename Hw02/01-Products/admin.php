<?php

// Đường dẫn file JSON
$file = __DIR__ . '/products.json';

// Đọc dữ liệu từ file JSON
$products = json_decode(file_get_contents($file), true);

if (!is_array($products)) {
    $products = [];
}

$error = '';


// ================== THÊM SẢN PHẨM ==================

if (isset($_POST['add'])) {

    $name  = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if ($name == '' || $price <= 0 || $image == '') {

        $error = 'Vui lòng nhập đầy đủ thông tin hợp lệ!';

    } else {

        // Tìm ID lớn nhất
        $maxId = 0;

        foreach ($products as $p) {

            if ($p['id'] > $maxId) {
                $maxId = $p['id'];
            }
        }

        // Tạo sản phẩm mới
        $newProduct = [
            'id'    => $maxId + 1,
            'name'  => $name,
            'price' => $price,
            'image' => $image
        ];

        // Thêm sản phẩm vào mảng
        $products[] = $newProduct;

        // Lưu dữ liệu vào JSON
        file_put_contents(
            $file,
            json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        header('Location: admin.php');
        exit;
    }
}


// ================== SỬA SẢN PHẨM ==================

if (isset($_POST['edit'])) {

    $id    = (int) ($_POST['id'] ?? 0);
    $name  = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if ($name == '' || $price <= 0 || $image == '') {

        $error = 'Vui lòng nhập đầy đủ thông tin hợp lệ!';

    } else {

        foreach ($products as &$p) {

            if ($p['id'] == $id) {

                $p['name']  = $name;
                $p['price'] = $price;
                $p['image'] = $image;

                break;
            }
        }

        unset($p);

        // Lưu dữ liệu sau khi sửa
        file_put_contents(
            $file,
            json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        header('Location: admin.php');
        exit;
    }
}


// ================== XÓA SẢN PHẨM ==================

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    foreach ($products as $key => $p) {

        if ($p['id'] == $id) {

            unset($products[$key]);
            break;
        }
    }

    // Đánh lại chỉ số mảng
    $products = array_values($products);

    // Lưu dữ liệu sau khi xóa
    file_put_contents(
        $file,
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    header('Location: admin.php');
    exit;
}


// ================== LẤY SẢN PHẨM CẦN SỬA ==================

$editProduct = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    foreach ($products as $p) {

        if ($p['id'] == $id) {

            $editProduct = $p;
            break;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>

    <style>

        body {
            font-family: Arial;
            margin: 30px;
            background: #f5f5f5;
        }

        h1 {
            text-align: center;
        }

        .form-box {
            width: 400px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            padding: 8px 15px;
            margin-top: 15px;
            cursor: pointer;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        img {
            width: 70px;
            height: 90px;
            object-fit: cover;
        }

        .error {
            color: red;
            text-align: center;
        }

        a {
            text-decoration: none;
        }

    </style>

</head>

<body>

    <h1>QUẢN LÝ SẢN PHẨM</h1>


    <!-- FORM THÊM / SỬA -->

    <div class="form-box">

        <?php if ($editProduct): ?>

            <h3>Sửa sản phẩm</h3>

        <?php else: ?>

            <h3>Thêm sản phẩm mới</h3>

        <?php endif; ?>


        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>


        <form method="POST">

            <?php if ($editProduct): ?>

                <input type="hidden" name="id"
                    value="<?= $editProduct['id'] ?>">

            <?php endif; ?>


            <label>Tên sản phẩm</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>"
                required
            >


            <label>Giá sản phẩm (VNĐ)</label>

            <input
                type="number"
                name="price"
                value="<?= $editProduct['price'] ?? '' ?>"
                min="1"
                required
            >


            <label>Tên file ảnh</label>

            <input
                type="text"
                name="image"
                value="<?= htmlspecialchars($editProduct['image'] ?? '') ?>"
                placeholder="VD: i1.png"
                required
            >


            <?php if ($editProduct): ?>

                <button type="submit" name="edit">
                    Lưu thay đổi
                </button>

                <a href="admin.php">Hủy</a>

            <?php else: ?>

                <button type="submit" name="add">
                    Thêm sản phẩm
                </button>

            <?php endif; ?>

        </form>

    </div>


    <!-- DANH SÁCH SẢN PHẨM -->

    <h2>Danh sách sản phẩm</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Chức năng</th>
        </tr>


        <?php foreach ($products as $p): ?>

            <tr>

                <td>
                    <?= $p['id'] ?>
                </td>

                <td>

                    <img
                        src="images/<?= htmlspecialchars($p['image']) ?>"
                        alt="<?= htmlspecialchars($p['name']) ?>"
                    >

                </td>

                <td>
                    <?= htmlspecialchars($p['name']) ?>
                </td>

                <td>
                    <?= number_format($p['price']) ?>đ
                </td>

                <td>

                    <a href="admin.php?edit=<?= $p['id'] ?>">
                        <button type="button">Sửa</button>
                    </a>

                    <a
                        href="admin.php?delete=<?= $p['id'] ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                    >
                        <button type="button">Xóa</button>
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>


    <br>

    <a href="index.php">Xem trang sản phẩm</a>

</body>

</html>