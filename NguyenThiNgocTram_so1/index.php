
<!DOCTYPE html>
<html>
<head>
    <title>Thông báo</title>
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

        button, a {
            background: #d81b60;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thông báo</h2>

        <p>Hãy chọn số tiền và phương thức thanh toán.</p>

        <form action="process.php" method="POST">

            <label>Số tiền:</label>
            <input type="number" name="amount" required min="1">

            <br><br>

            <label>Phương thức thanh toán:</label>

            <select name="payment" required>
                <option value="visa">Visa</option>
                <option value="paypal">PayPal</option>
                <option value="momo">MoMo</option>
            </select>

            <br><br>

            <button type="submit">OK</button>

        </form>
    
</body>
</html>
