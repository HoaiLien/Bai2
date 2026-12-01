
<?php
include 'xuly.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm học sinh</title>
</head>
<body>

    <h2>BẢNG ĐIỂM HỌC SINH</h2>

    <form method="POST">

        <label>HK1:</label>
        <input type="text" name="hk1"
        value="<?php echo htmlspecialchars($hk1); ?>">
        <br><br>

        <label>HK2:</label>
        <input type="text" name="hk2"
        value="<?php echo htmlspecialchars($hk2); ?>">
        <br><br>

        <label>Email:</label>
        <input type="text" name="email"
        value="<?php echo htmlspecialchars($email); ?>">
        <br><br>

        <label>Year:</label>
        <select name="year">
            <option value="1" <?php if ($year == "1") echo "selected"; ?>>
                Năm 1
            </option>

            <option value="2" <?php if ($year == "2") echo "selected"; ?>>
                Năm 2
            </option>
        </select>
        <br><br>

        <label>Điểm trung bình:</label>
        <input type="text"
        value="<?php
            if ($diemTB !== null) {
                echo number_format($diemTB, 2);
            }
        ?>"
        readonly>
        <br><br>

        <button type="submit">Tính Điểm</button>

    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (!empty($error)) {
            foreach ($error as $err) {
                echo "<p style='color:red;'>" . htmlspecialchars($err) . "</p>";
            }
        } else {
            echo "<p>Tính điểm thành công!</p>";
        }

    }
    ?>

</body>
</html>
