<?php
require_once "../../../dbconnect.php";
session_start();

// Kiểm tra xem ID danh mục đã được truyền vào hay chưa
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "ID danh mục không hợp lệ.";
    header('Location: index.php');
    exit();
}

$category_id = mysqli_real_escape_string($conn, $_GET['id']);

// Lấy thông tin danh mục từ CSDL để hiển thị lên form
$sql = "SELECT * FROM categories WHERE category_id = '$category_id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Kiểm tra xem danh mục có tồn tại hay không
if (!$row) {
    $_SESSION['error_message'] = "Danh mục không tồn tại.";
    header('Location: index.php');
    exit();
}

// Xử lý logic khi người dùng gửi form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Làm sạch dữ liệu đầu vào để tránh SQL injection
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));

    // Kiểm tra xem tên danh mục đã tồn tại chưa (ngoại trừ bản ghi hiện tại)
    $check_sql = "SELECT * FROM categories WHERE name = '$name' AND category_id != '$category_id'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Tên danh mục đã tồn tại, lưu thông báo lỗi
        $_SESSION['error_message'] = "Tên danh mục '$name' đã tồn tại. Vui lòng nhập tên khác.";
    } else {
        // Cập nhật danh mục
        $sql = "UPDATE categories SET name = '$name', description = '$description' WHERE category_id = '$category_id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $_SESSION['success_message'] = "Cập nhật danh mục thành công!";
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Có lỗi xảy ra: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa danh mục</title>
    <!-- Bootstrap 5.2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome 5.15 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-3">
                <?php require_once "../../layouts/sidebar.php"; ?>
            </div>
            <div class="col-9">
                <h2>Chỉnh sửa danh mục</h2>

                <?php if (isset($_SESSION['error_message'])) : ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; ?></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['success_message'])) : ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success_message']; ?></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên danh mục</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>