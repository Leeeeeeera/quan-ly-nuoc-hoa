<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['cart'])) {
    if (isset($_POST['name']) && isset($_POST['address']) && isset($_POST['phone'])) {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];

        include_once __DIR__ . "/dbconnect.php";

        $query = "INSERT INTO orders (order_date, total_amount, status, name, address, phone)
                  VALUES (NOW(), 0, 'Đang xử lý', '$name', '$address', '$phone')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $order_id = mysqli_insert_id($conn);

            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                if (!is_numeric($product_id)) continue;

                $query = "SELECT price FROM products WHERE product_id = '$product_id'";
                $rs = mysqli_query($conn, $query);

                if ($rs && mysqli_num_rows($rs) > 0) {
                    $row = mysqli_fetch_assoc($rs);
                    $price = floatval($row['price']);

                    $query = "INSERT INTO order_details (order_id, product_id, quantity, price)
                              VALUES ('$order_id', '$product_id', '$quantity', '$price')";
                    mysqli_query($conn, $query);
                }
            }

            $query = "UPDATE orders 
                      SET total_amount = (SELECT SUM(price * quantity) FROM order_details WHERE order_id = '$order_id')
                      WHERE order_id = '$order_id'";
            mysqli_query($conn, $query);

            unset($_SESSION['cart']);

            // Thông báo JS + redirect về index.php
            echo "<script>
                    alert('✅ Đặt hàng thành công! Chúng tôi sẽ vận chuyển đơn hàng bạn sớm nhất.');
                    window.location.href = 'index.php';
                  </script>";
            exit();
        } else {
            echo "<script>alert('❌ Đặt hàng không thành công. Vui lòng thử lại.');</script>";
        }

        mysqli_close($conn);
    } else {
        echo "<script>alert('⚠️ Vui lòng nhập đầy đủ thông tin người đặt hàng.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="images/favicon.png">
    <title>Đặt hàng</title>
    <?php include_once __DIR__ . "/styles.php"; ?>
</head>
<body>
    <div class="wrapper">
        <?php include_once __DIR__ . "/fontend/layouts/header.php"; ?>
        <div class="container_fullwidth">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1>Đặt hàng</h1>
                        <form action="checkout.php" method="post">
                            <div class="form-group">
                                <label for="name">Họ và tên:</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="address">Địa chỉ:</label>
                                <input type="text" name="address" id="address" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Số điện thoại:</label>
                                <input type="text" name="phone" id="phone" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Đặt hàng</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once __DIR__ . "/fontend/layouts/footer.php"; ?>
    </div>
    <?php include_once __DIR__ . "/scripts.php"; ?>
</body>
</html>
