<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đọc cookie</title>
</head>
<body>
    <?php
        if(isset($_COOKIE["khach_hang"]))
        {
            echo "Thông tin khách hàng đã lưu trong cookie: <br>";
            echo $_COOKIE["khach_hang"];
        }
        else
        {
            echo "Chưa có cookie nào!";
        }
    ?>
    <br><a href="cookie.php">Quay lại</a>
</body>
</html>
