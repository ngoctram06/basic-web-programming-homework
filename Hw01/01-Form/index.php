<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm học sinh</title>
</head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #333;
        }

        form {
            margin-top: 20px;
        }

        p {
            margin-bottom: 10px;
        }

        input[type="number"],
        select {
            padding: 5px;
            width: 200px;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        form {
            margin: 20px auto;
            width: 400px;
        }
    </style>
<body>

    <h1>FORM TÍNH ĐIỂM HỌC SINH</h1>
    <form action="" method="POST">
        <p>
            Điểm học kỳ 1:
            <input type="number" name="diem1"
                   min="0" max="10" step="0.1" required>
        </p>

        <p>
            Điểm học kỳ 2:
            <input type="number" name="diem2"
                   min="0" max="10" step="0.1" required>
        </p>

        <p>
            Chọn học kỳ:
            <select name="hocky" required>
                <option value="">-- Chọn học kỳ --</option>
                <option value="1">Học kỳ 1</option>
                <option value="2">Học kỳ 2</option>
            </select>
        </p>

        <button type="submit" name="tinh">Tính điểm</button>

    </form>

    <?php include "xuly.php"; ?>

</body>
</html>