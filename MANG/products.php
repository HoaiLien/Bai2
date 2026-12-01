
<?php
$product = array(
    "SP1" => array(
        "name" => "Áo dài thêu họa tiết",
        "price" => 1122000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRT5-bXzcXnsBWNLP4rvDPumbg6ZKRJvWOMzz3KjjXamA&s=10"
    ),

    "SP2" => array(
        "name" => "Áo dài truyền thống",
        "price" => 900000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0H4djPxDhfxyFnaCAa0Vt1vbxCSm4BTqMG9NBaGHLhA&s=10"
    ),

    "SP3" => array(
        "name" => "Áo dài",
        "price" => 1500000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRd2B1VysOsDp8z7jC6hZNg_R4nWzU0cbmUI1PnnfOEWA&s=10"
    ),

    "SP4" => array(
        "name" => "Áo dài hiện đại",
        "price" => 2640000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSWcO_g_BD-Lipj_fbtpEMUZ2b6-rNjdwaNxHYVhLuLrA&s=10"
    )
);

// Xử lý thêm sản phẩm bằng POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $price = $_POST["price"];
    $image = $_POST["image"];

    if (!empty($name) && !empty($price) && !empty($image) && is_numeric($price) && $price > 0) {

        $id = "SP" . (count($product) + 1);

        $product[$id] = array(
            "name" => $name,
            "price" => $price,
            "image" => $image
        );
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>

<style>
    body {
        margin: 0;
        padding: 20px;
        font-family: Arial;
    }

    h3 {
        text-align: center;
        margin-bottom: 25px;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        width: 100%;
    }

    .card {
        width: 155px;
        border: 1px solid #ddd;
        padding: 5px;
        text-align: center;
    }

    .card img {
        width: 145px;
        height: 220px;
        object-fit: cover;
    }

    .card h4 {
        font-size: 14px;
        font-weight: normal;
    }

    .card p {
        font-size: 12px;
    }

    button {
        background: white;
        border: 1px solid #d6c65b;
        padding: 5px 10px;
        cursor: pointer;
    }

    .form {
        width: 300px;
        margin: 20px auto;
        padding: 15px;
        border: 1px solid #ddd;
    }

    .form input {
        width: 95%;
        padding: 7px;
        margin: 7px 0;
    }
</style>
</head>

<body>

    <h3>THÊM SẢN PHẨM</h3>

    <form method="POST" class="form">

        <label>Tên sản phẩm:</label>
        <input type="text" name="name" required>

        <label>Giá sản phẩm:</label>
        <input type="number" name="price" required>

        <label>Link hình ảnh:</label>
        <input type="text" name="image" required>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <h3>Sản phẩm bán chạy</h3>

    <div class="container">

        <?php
        foreach($product as $key => $value) {
        ?>

            <div class="card">

                <img src="<?php echo htmlspecialchars($value["image"]); ?>">

                <h4>
                    <?php echo htmlspecialchars($value["name"]); ?>
                </h4>

                <p>
                    <?php echo number_format($value["price"]); ?>đ
                </p>

                <button>🛒</button>

            </div>

        <?php
        }
        ?>

    </div>

</body>
</html>
