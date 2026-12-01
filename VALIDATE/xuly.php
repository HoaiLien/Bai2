
<?php

// Lấy dữ liệu từ Form
$hk1 = $_POST["hk1"] ?? "";
$hk2 = $_POST["hk2"] ?? "";
$email = $_POST["email"] ?? "";
$year = $_POST["year"] ?? "1";

// Khai báo biến
$error = [];
$diemTB = null;

// Kiểm tra khi nhấn nút Tính Điểm
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate HK1
    if ($hk1 == "") {
        $error[] = "HK1 không được để trống!";
    } elseif (!is_numeric($hk1)) {
        $error[] = "HK1 phải là số!";
    } elseif ($hk1 < 0) {
        $error[] = "HK1 không được bé hơn 0!";
    } elseif ($hk1 > 10) {
        $error[] = "HK1 không được lớn hơn 10!";
    }

    // Validate HK2
    if ($hk2 == "") {
        $error[] = "HK2 không được để trống!";
    } elseif (!is_numeric($hk2)) {
        $error[] = "HK2 phải là số!";
    } elseif ($hk2 < 0) {
        $error[] = "HK2 không được bé hơn 0!";
    } elseif ($hk2 > 10) {
        $error[] = "HK2 không được lớn hơn 10!";
    }

    // Validate Email
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Email không đúng định dạng!";
    }

    // Validate Year
    if ($year != "1" && $year != "2") {
        $error[] = "Year không hợp lệ!";
    }

    // Tính điểm trung bình
    if (empty($error)) {

        if ($year == "1") {
            $diemTB = ((float)$hk1 + (float)$hk2) / 2;
        } elseif ($year == "2") {
            $diemTB = ((float)$hk1 + (float)$hk2) / 3;
        }

    }

}
?>
