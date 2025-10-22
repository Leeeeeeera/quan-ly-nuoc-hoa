<?php
require_once "../../../dbconnect.php";
session_start();

// Kiểm tra xem ID xuất xứ đã được truyền vào hay chưa
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "Không tìm thấy xuất xứ.";
    header('Location: index.php');
    exit();
}

$origin_id = $_GET['id'];

// Lấy thông tin xuất xứ từ CSDL để hiển thị trên thông báo xác nhận xóa
$sql = "SELECT * FROM origins WHERE origin_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $origin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Kiểm tra xem xuất xứ có tồn tại hay không
if (!$row) {
    $_SESSION['error_message'] = "Không tìm thấy xuất xứ.";
    header('Location: index.php');
    exit();
}

// Kiểm tra xem xuất xứ có đang được sử dụng trong bảng products không
$checkSql = "SELECT COUNT(*) as product_count FROM products WHERE origin_id = ?";
$checkStmt = mysqli_prepare($conn, $checkSql);
mysqli_stmt_bind_param($checkStmt, "i", $origin_id);
mysqli_stmt_execute($checkStmt);
$checkResult = mysqli_stmt_get_result($checkStmt);
$checkRow = mysqli_fetch_assoc($checkResult);
$productCount = $checkRow['product_count'];
mysqli_stmt_close($checkStmt);

// Xử lý logic khi người dùng xác nhận xóa
if (isset($_POST['delete'])) {
    // Nếu có sản phẩm liên quan, không cho phép xóa
    if ($productCount > 0) {
        $_SESSION['error_message'] = "Không thể xóa xuất xứ vì đang được sử dụng bởi $productCount sản phẩm.";
        header('Location: index.php');
        exit();
    }

    // Nếu không có sản phẩm liên quan, tiến hành xóa xuất xứ
    $deleteSql = "DELETE FROM origins WHERE origin_id = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteSql);
    mysqli_stmt_bind_param($deleteStmt, "i", $origin_id);
    mysqli_stmt_execute($deleteStmt);

    if ($deleteStmt && mysqli_affected_rows($conn) > 0) {
        $_SESSION['success_message'] = 'Xóa xuất xứ thành công!';
    } else {
        $_SESSION['error_message'] = "Có lỗi xảy ra: " . mysqli_error($conn);
    }

    mysqli_stmt_close($deleteStmt);
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa xuất xứ</title>
    <!-- Bootstrap 5.2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-3">
                <?php require_once "../../layouts/sidebar.php"; ?>
            </div>
            <div class="col-9">
                <h2>Xóa xuất xứ</h2>

                <?php if (isset($_SESSION['success_message'])) : ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success_message']; ?></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])) : ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; ?></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <div class="alert alert-danger">
                    <p>Bạn có chắc chắn muốn xóa xuất xứ sau? Bạn sẽ không thể hoàn tác lại hành động này!</p>
                    <p><strong>Tên xuất xứ:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                    <?php if ($productCount > 0) : ?>
                        <p><strong>Lưu ý:</strong> Có <?php echo $productCount; ?> sản phẩm đang sử dụng xuất xứ này. Bạn không thể xóa xuất xứ này trừ khi các sản phẩm liên quan được xóa trước.</p>
                    <?php endif; ?>
                </div>

                <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa xuất xứ này?')">
                    <button type="submit" name="delete" class="btn btn-danger" <?php echo $productCount > 0 ? 'disabled' : ''; ?>>Xóa</button>
                    <a href="index.php" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>