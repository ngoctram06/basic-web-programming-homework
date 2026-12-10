
<!DOCTYPE html>
<html>
<head>
    <title>Payment Result</title>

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

<?php

// Abstract class
abstract class Payment {
    protected $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }

    // Abstract method
    abstract public function pay();
}

// Visa class
class Visa extends Payment {
    public function pay() {
        return "Visa đã chuyển tiền $" . $this->amount;
    }
}

// PayPal class
class PayPal extends Payment {
    public function pay() {
        return "PayPal đã chuyển tiền $" . $this->amount;
    }
}

// MoMo class
class MoMo extends Payment {
    public function pay() {
        return "MoMo đã chuyển tiền $" . $this->amount;
    }
}

// Get data from form
if (isset($_POST['amount']) && isset($_POST['payment'])) {

    $amount = $_POST['amount'];
    $method = $_POST['payment'];

    // Select payment method
    if ($method == "visa") {
        $payment = new Visa($amount);
    }
    else if ($method == "paypal") {
        $payment = new PayPal($amount);
    }
    else if ($method == "momo") {
        $payment = new MoMo($amount);
    }
    else {
        die("Không có phương thức thanh toán hợp lệ!");
    }

    $message = $payment->pay();

    echo "<p>$message</p>";
    echo '<a href="index.php">Quay lại</a>';

}
else {
    echo "Không có thông tin thanh toán!";
}

?>

</div>

</body>
</html>
