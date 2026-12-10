
<!DOCTYPE html>
<html>
<head>
    <title>Kết quả thanh toán</title>

    <style>
        body {
            background: #fce4ec;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        a {
            background: #d81b60;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="container">

        <h2>Kết quả thanh toán</h2>

        <p>
            <?php
                if (isset($_GET['message'])) {
                    echo htmlspecialchars($_GET['message']);
                } else {
                    echo "Không có thông tin thanh toán!";
                }
            ?>
        </p>

        <a href="index.php">Back</a>

    </div>

</body>
</html>
