<?php
session_start();

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Kiểm tra xem sản phẩm có trong giỏ hàng hay không
    if (isset($_SESSION['cart'][$product_id])) {
        // Xóa sản phẩm khỏi giỏ hàng
        unset($_SESSION['cart'][$product_id]);
    }

    // Chuyển hướng trở lại trang giỏ hàng
    header("Location: cart.php");
    exit();
}

// Nếu không có product_id thì cũng quay lại giỏ hàng
header("Location: cart.php");
exit();
?>
