<?php
if (isset($_POST['tinh'])) {

    // 1. Nhận dữ liệu
    $diem1 = $_POST['diem1'] ?? '';
    $diem2 = $_POST['diem2'] ?? '';
    $hocky = $_POST['hocky'] ?? '';

    // 2. Validate dữ liệu
    $loi = "";

    // Kiểm tra không để trống
    if ($diem1 === '' || $diem2 === '' || $hocky === '') {
        $loi = "Vui lòng nhập đầy đủ thông tin!";
    }

    // Kiểm tra điểm có phải số không
    elseif (!is_numeric($diem1) || !is_numeric($diem2)) {
        $loi = "Điểm phải là số!";
    }

    // Kiểm tra điểm từ 0 đến 10
    elseif ($diem1 < 0 || $diem1 > 10 ||
            $diem2 < 0 || $diem2 > 10) {
        $loi = "Điểm phải nằm trong khoảng từ 0 đến 10!";
    }

    // Kiểm tra học kỳ
    elseif ($hocky != "1" && $hocky != "2") {
        $loi = "Học kỳ không hợp lệ!";
    }

    // 3. Nếu có lỗi thì thông báo
    if ($loi != "") {
        echo "<p style='color:red;'>$loi</p>";
    }

    // 4. Nếu dữ liệu hợp lệ thì tính điểm
    else {

        $diem1 = (float)$diem1;
        $diem2 = (float)$diem2;

        $dtb = ($diem1 + $diem2) / 2;

        // Chọn học kỳ
        switch ($hocky) {
            case "1":
                $tenhk = "Học kỳ 1";
                break;

            case "2":
                $tenhk = "Học kỳ 2";
                break;
        }

        // 5. Xếp loại học lực
        switch (true) {

            case ($dtb > 9):
                $xeploai = "Giỏi";
                break;

            case ($dtb > 7):
                $xeploai = "Khá";
                break;

            case ($dtb > 4):
                $xeploai = "Trung bình";
                break;

            case ($dtb >= 3):
                $xeploai = "Yếu";
                break;

            default:
                $xeploai = "Kém";
        }

        // 6. Xuất kết quả
        echo "<h1>KẾT QUẢ</h1>";

        echo "Điểm học kỳ 1: $diem1 <br>";
        echo "Điểm học kỳ 2: $diem2 <br>";
        echo "Học kỳ được chọn: $tenhk <br>";
        echo "Điểm trung bình: $dtb <br>";
        echo "Xếp loại: $xeploai";
    }
}
?>