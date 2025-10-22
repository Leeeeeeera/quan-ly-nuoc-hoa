<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['phone_number']) && !empty($_POST['phone_number'])) {
        $phone_number = $_POST['phone_number'];

        if (isset($_SESSION['orders']) && !empty($_SESSION['orders'])) {
            $found = false;

            foreach ($_SESSION['orders'] as $order) {
                if ($order['phone'] === $phone_number) {
                    echo "Số đơn hàng: " . $order['order_number'] . "<br>";
                    echo "Trạng thái: " . $order['status'] . "<br><hr>";
                    $found = true;
                }
            }

            if (!$found) {
                echo "Không tìm thấy đơn hàng với số điện thoại: $phone_number";
            }
        } else {
            echo "Không có đơn hàng nào trong hệ thống";
        }
    } else {
        echo "Vui lòng nhập số điện thoại để tìm kiếm";
    }
} else {
    echo "Phương thức không được hỗ trợ";
}
?>
