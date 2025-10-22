<?php
require_once "../../../dbconnect.php";
session_start();

// Kiểm tra nếu không có tham số id trong URL
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "Không tìm thấy đơn hàng.";
    header("Location: index.php");
    exit;
}

$orderID = $_GET['id'];

// Bắt đầu giao dịch để đảm bảo tính toàn vẹn dữ liệu
mysqli_begin_transaction($conn);

try {
    // Xóa các bản ghi trong bảng order_details trước
    $query1 = "DELETE FROM order_details WHERE order_id = $orderID";
    $result1 = mysqli_query($conn, $query1);

    if (!$result1) {
        throw new Exception("Lỗi khi xóa chi tiết đơn hàng: " . mysqli_error($conn));
    }

    // Sau đó xóa bản ghi trong bảng orders
    $query2 = "DELETE FROM orders WHERE order_id = $orderID";
    $result2 = mysqli_query($conn, $query2);

    if (!$result2) {
        throw new Exception("Lỗi khi xóa đơn hàng: " . mysqli_error($conn));
    }

    // Nếu mọi thứ thành công, xác nhận giao dịch
    mysqli_commit($conn);

    $_SESSION['success_message'] = "Đơn hàng đã được xóa thành công.";
} catch (Exception $e) {
    // Nếu có lỗi, hoàn tác giao dịch
    mysqli_rollback($conn);
    $_SESSION['error_message'] = $e->getMessage();
}

header("Location: index.php");
exit;
?>