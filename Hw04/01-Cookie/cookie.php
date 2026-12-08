<?php
    session_start();
    $flag = 0;
    if(!empty($_POST["name"]) && !empty($_POST["mail"]) && !empty($_POST["add"]))
    {
        $inform = $_POST["name"]." - ". $_POST["mail"]." - ". $_POST["add"];
        setcookie("khach_hang", $inform, time()+3600);
        $_COOKIE["khach_hang"] = $inform; // setcookie chua cap nhat $_COOKIE ngay, nen gan tay
        $flag = 1;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cookie</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe, #ede9fe);
            font-family: "Segoe UI", Arial, sans-serif;
            padding: 40px 10px;
        }
        table {
            width: 100%;
            max-width: 480px;
            margin: 0 auto 25px auto;
            border-spacing: 0;
            background-color: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
        }
        td {
            padding: 14px 20px;
            font-size: 17px;
            color: #374151;
            border-bottom: 1px solid #f3f4f6;
        }
        td:first-child {
            width: 35%;
            font-weight: 600;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            font-size: 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
        }
        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px #e0e7ff;
        }
        button {
            padding: 10px 40px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.85;
        }
        .center {
            text-align: center;
        }
        .center td {
            width: auto;
            border-bottom: none;
        }
        tr.center:first-child td {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            color: white;
            font-size: 22px;
            font-weight: 700;
        }
        font tr.center:first-child td {
            background: linear-gradient(90deg, #0ea5e9, #06b6d4);
            font-size: 18px;
            line-height: 1.7;
            font-weight: 400;
        }
        font a {
            color: #fef08a;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <table>
            <tr class="center">
                <td colspan="2">
                    THÔNG TIN ĐĂNG NHẬP
                </td>
            </tr>
            <tr>
                <td>
                    Họ và tên:
                </td>
                <td>
                    <input name="name" type="text" id="name" value="<?php if(isset($_POST['name'])) echo $_POST["name"]; ?>" size="20"/>
                </td>
            </tr>
            <tr>
                <td>
                    Email:
                </td>
                <td>
                    <input type="text" name="mail" value="<?php if(isset($_POST['mail'])) echo $_POST["mail"]; ?>">
                </td>
            </tr>
            <tr>
                <td>
                    Địa chỉ:
                </td>
                <td>
                    <input type="text" name="add" value="<?php if(isset($_POST['add'])) echo $_POST["add"]; ?>">
                </td>
            </tr>
            <tr class="center">
                <td colspan="2">
                    <button type="submit">Xác nhận</button>
                </td>
            </tr>
        </table>
    </form>

    <font color="#1E50C4">
        <?php
            if($flag==1)
            {
                echo "<table><tr class='center'><td>";
                echo "<font color='#ffffff'>Thông tin khách hàng: </br>";
                echo $_COOKIE["khach_hang"]. "<br>";
                echo "<a href='cookies_doc.php'>Click here!</a>";
                echo "</td></tr></table>";
            }
        ?>
    </font>
</body>
</html>
