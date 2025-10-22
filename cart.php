<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="images/favicon.png">
    <title>Giỏ hàng</title>
    <?php
    include_once __DIR__ . "/styles.php";
    ?>
</head>

<body>
    <div class="wrapper">
        <?php
        include_once __DIR__ . "/fontend/layouts/header.php";
        ?>
        <div class="container_fullwidth">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1>Giỏ hàng</h1>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá</th>
                                    <th>Tổng cộng</th>
                                    <th>Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Bước 1: Kiểm tra xem có sản phẩm trong giỏ hàng không
                                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                                    // Bước 2: Kết nối đến cơ sở dữ liệu
                                    include_once __DIR__ . "/dbconnect.php";

                                    // Khởi tạo tổng
                                    $total = 0;

                                    // Bước 3: Lặp qua các sản phẩm trong giỏ hàng
                                    foreach ($_SESSION['cart'] as $product_id => $quantity) {
                                        // Bỏ qua các key không phải sản phẩm (vd: name, address, phone, status)
                                        if (!is_numeric($product_id)) {
                                            continue;
                                        }

                                        $query = "SELECT product_id, name, price FROM products WHERE product_id = '$product_id'";
                                        $result = mysqli_query($conn, $query);

                                        if ($result && mysqli_num_rows($result) > 0) {
                                            $row = mysqli_fetch_assoc($result);
                                            $product_name = $row['name'];
                                            $price = floatval($row['price']);

                                            $quantity = intval($_SESSION['cart'][$product_id]);
                                            $subtotal = $price * $quantity;

                                            // Cộng vào tổng
                                            $total += $subtotal;

                                            $formatted_price = number_format($price);
                                            $formatted_subtotal = number_format($subtotal);

                                            echo "<tr>";
                                            echo "<td>$product_name</td>";
                                            echo "<td>
                                                    <form action='update_cart.php' method='POST' style='display:inline-block'>
                                                        <input type='hidden' name='product_id' value='$product_id'>
                                                        <button type='submit' name='action' value='decrease' class='btn btn-sm btn-secondary' " . ($quantity <= 1 ? "disabled" : "") . ">-</button>
                                                    </form>
                                                    <span style='margin:0 10px;'>$quantity</span>
                                                    <form action='update_cart.php' method='POST' style='display:inline-block'>
                                                        <input type='hidden' name='product_id' value='$product_id'>
                                                        <button type='submit' name='action' value='increase' class='btn btn-sm btn-secondary'>+</button>
                                                    </form>
                                                  </td>";
                                            echo "<td>$formatted_price VNĐ</td>";
                                            echo "<td>$formatted_subtotal VNĐ</td>";
                                            echo "<td><a href='remove_from_cart.php?product_id=$product_id'>Xóa</a></td>";
                                            echo "</tr>";
                                        }
                                    }

                                    // Hiển thị dòng Tổng cộng (Giá tổng sản phẩm)
                                    $formatted_total = number_format($total);
                                    echo "<tr>";
                                    echo "<td colspan='3' style='text-align:right; font-weight:bold;'>Giá tổng sản phẩm:</td>";
                                    echo "<td>$formatted_total VNĐ</td>";
                                    echo "<td></td>";
                                    echo "</tr>";

                                    // Hiển thị trạng thái của order
                                    $status = isset($_SESSION['cart']['status']) ? $_SESSION['cart']['status'] : '';
                                    echo "<tr>";
                                    echo "<td colspan='4'>Trạng thái đơn hàng: $status</td>";
                                    echo "<td></td>";
                                    echo "</tr>";

                                    // Bước 5: Đóng kết nối
                                    mysqli_close($conn);
                                } else {
                                    // Hiển thị thông báo nếu giỏ hàng trống
                                    echo "<tr><td colspan='5'>Giỏ hàng trống.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <?php
                        // Kiểm tra xem có sản phẩm trong giỏ hàng hay không
                        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                            // Thêm 3 trường dữ liệu mới vào $_SESSION['cart']
                            $_SESSION['cart']['name'] = '';       // Tên người đặt hàng
                            $_SESSION['cart']['address'] = '';    // Địa chỉ người đặt hàng
                            $_SESSION['cart']['phone'] = '';      // Số điện thoại người đặt hàng
                            $_SESSION['cart']['status'] = 'Đang chờ';     // Trạng thái của order

                            echo '<a class="btn btn-primary" href="checkout.php">Đặt hàng</a>';
                        }
                        ?>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <form action="order.php" method="POST">
                            <div class="form-group">
                                <label for="order_number">Nhập số điện thoại đơn hàng của bạn:</label>
                                <input type="text" class="form-control" id="order_number" name="phone_number">
                            </div>
                            <button type="submit" class="btn btn-primary">Tìm kiếm đơn hàng</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        include_once __DIR__ . "/fontend/layouts/footer.php";
        ?>
    </div>
    <?php
    include_once __DIR__ . "/scripts.php";
    ?>
</body>

</html>
