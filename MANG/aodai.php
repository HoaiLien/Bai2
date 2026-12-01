
<?php
session_start();

// 1. KHOI TAO SAN PHAM BAN DAU
if (!isset($_SESSION['product'])) {

    $_SESSION['product'] = array(
        array(
            "id" => "SP1",
            "name" => "Áo dài thêu họa tiết",
            "price" => 1122000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRT5-bXzcXnsBWNLP4rvDPumbg6ZKRJvWOMzz3KjjXamA&s=10"
        ),
        array(
            "id" => "SP2",
            "name" => "Áo dài truyền thống",
            "price" => 900000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0H4djPxDhfxyFnaCAa0Vt1vbxCSm4BTqMG9NBaGHLhA&s=10"
        ),
        array(
            "id" => "SP3",
            "name" => "Áo dài",
            "price" => 1500000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRd2B1VysOsDp8z7jC6hZNg_R4nWzU0cbmUI1PnnfOEWA&s=10"
        ),
        array(
            "id" => "SP4",
            "name" => "Áo dài hiện đại",
            "price" => 2640000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSWcO_g_BD-Lipj_fbtpEMUZ2b6-rNjdwaNxHYVhLuLrA&s=10"
        )
    );

    $_SESSION['next_id'] = 5;
}

// 2. DAM BAO SAN PHAM CU CO ID
foreach ($_SESSION['product'] as $key => $value) {
    if (!isset($value['id'])) {
        $_SESSION['product'][$key]['id'] = "SP" . $_SESSION['next_id'];
        $_SESSION['next_id']++;
    }
}

// DAM BAO ID TIEP THEO KHONG BI TRUNG
if (!isset($_SESSION['next_id'])) {
    $_SESSION['next_id'] = 5;
}

// 3. THEM MOT SAN PHAM
if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $image = trim($_POST['image']);

    if ($name != "" && is_numeric($price) && $price > 0 && $image != "") {

        $new_product = array(
            "id" => "SP" . $_SESSION['next_id'],
            "name" => $name,
            "price" => $price,
            "image" => $image
        );

        array_push($_SESSION['product'], $new_product);

        $_SESSION['next_id']++;
    }

    header("Location: aodai.php");
    exit;
}

// 4. SUA SAN PHAM
if (isset($_POST['update'])) {

    foreach ($_SESSION['product'] as $key => $value) {

        if ($value['id'] == $_POST['id']) {

            $_SESSION['product'][$key]['name'] = trim($_POST['name']);
            $_SESSION['product'][$key]['price'] = $_POST['price'];
            $_SESSION['product'][$key]['image'] = trim($_POST['image']);

            break;
        }
    }

    header("Location: aodai.php");
    exit;
}

// 5. XOA SAN PHAM
if (isset($_POST['delete'])) {

    foreach ($_SESSION['product'] as $key => $value) {

        if ($value['id'] == $_POST['id']) {

            unset($_SESSION['product'][$key]);
            break;
        }
    }

    header("Location: aodai.php");
    exit;
}

// 6. LAY SAN PHAM CAN SUA
$edit_product = null;

if (isset($_GET['edit'])) {

    foreach ($_SESSION['product'] as $value) {

        if ($value['id'] == $_GET['edit']) {
            $edit_product = $value;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin áo dài</title>

    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        h2, h3 {
            text-align: center;
            color: #8b2942;
        }

        .form {
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
        }

        .form input {
            width: 95%;
            padding: 8px;
            margin: 7px 0 15px;
        }

        button {
            padding: 7px 12px;
            background: white;
            border: 1px solid #d6c65b;
            cursor: pointer;
        }

        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            width: 180px;
            padding: 10px;
            background: white;
            border: 1px solid #ddd;
            text-align: center;
        }

        .card img {
            width: 170px;
            height: 220px;
            object-fit: cover;
        }

        .card h4 {
            font-size: 14px;
            font-weight: normal;
        }

        .card p {
            color: #8b2942;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .delete {
            color: red;
        }
    </style>
</head>

<body>

    <h2>ADMIN QUẢN LÝ ÁO DÀI</h2>

    <h3>
        <?php
        if ($edit_product != null) {
            echo "SỬA SẢN PHẨM";
        } else {
            echo "THÊM SẢN PHẨM";
        }
        ?>
    </h3>

    <!-- FORM THEM VA SUA SAN PHAM -->
    <form method="POST" class="form">

        <?php if ($edit_product != null) { ?>

            <input type="hidden" name="id"
            value="<?php echo htmlspecialchars($edit_product['id']); ?>">

        <?php } ?>

        <label>Tên sản phẩm:</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>"
        required>

        <label>Giá sản phẩm:</label>
        <input type="number" name="price"
        value="<?php echo htmlspecialchars($edit_product['price'] ?? ''); ?>"
        min="1" required>

        <label>Link hình ảnh:</label>
        <input type="text" name="image"
        value="<?php echo htmlspecialchars($edit_product['image'] ?? ''); ?>"
        required>

        <?php if ($edit_product != null) { ?>

            <button type="submit" name="update">Cập nhật</button>
            <a href="aodai.php">Hủy</a>

        <?php } else { ?>

            <button type="submit" name="add">Thêm sản phẩm</button>

        <?php } ?>

    </form>

    <h3>DANH SÁCH SẢN PHẨM ÁO DÀI</h3>

    <div class="container">

        <?php foreach ($_SESSION['product'] as $value) { ?>

            <div class="card">

                <img
                    src="<?php echo htmlspecialchars($value['image'] ?? ''); ?>"
                    alt="Ảnh áo dài"
                >

                <h4>
                    <?php echo htmlspecialchars($value['name'] ?? ''); ?>
                </h4>

                <p>
                    <?php echo number_format($value['price'] ?? 0); ?>đ
                </p>

                <div class="actions">

                    <a href="aodai.php?edit=<?php echo urlencode($value['id'] ?? ''); ?>">
                        <button type="button">Sửa</button>
                    </a>

                    <form method="POST">

                        <input type="hidden" name="id"
                        value="<?php echo htmlspecialchars($value['id'] ?? ''); ?>">

                        <button type="submit" name="delete"
                        class="delete"
                        onclick="return confirm('Bạn có muốn xóa sản phẩm này không?')">
                            Xóa
                        </button>

                    </form>

                </div>

            </div>

        <?php } ?>

    </div>

</body>
</html>
