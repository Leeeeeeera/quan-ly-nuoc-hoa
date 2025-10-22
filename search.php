<?php
// Include file styles (nếu cần cho giao diện)
include_once __DIR__ . "/styles.php";

// Include file kết nối database
include_once __DIR__ . "/dbconnect.php";

// Kiểm tra kết nối database
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

// Include header
include_once __DIR__ . "/fontend/layouts/header.php";

// Khởi tạo biến
$query = "";
$results = [];

try {
    if (isset($_GET['query']) && !empty($_GET['query'])) {
        // Lấy từ khóa tìm kiếm từ tham số 'query' và bảo vệ chống SQL injection
        $query = mysqli_real_escape_string($conn, trim($_GET['query']));
        
        // Truy vấn tìm kiếm sản phẩm theo tên từ bảng products
        $sql = "SELECT * FROM products WHERE name LIKE '%$query%' ORDER BY name ASC";
        $result = mysqli_query($conn, $sql);

        // Kiểm tra lỗi truy vấn
        if (!$result) {
            throw new Exception("Lỗi truy vấn: " . mysqli_error($conn));
        }

        // Lưu kết quả vào mảng
        $results = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
} catch (Exception $e) {
    echo "<div class='container mt-4'>";
    echo "<p class='text-danger'>Lỗi: " . $e->getMessage() . "</p>";
    echo "</div>";
} finally {
    // Đóng kết nối
    if (isset($conn)) {
        mysqli_close($conn);
    }
}
?>

<!-- Nội dung trang tìm kiếm -->
<div class="container mt-4">
    <h3 class="mb-0">Kết quả tìm kiếm cho: <b><?php echo htmlspecialchars($query); ?></b></h3>

    <?php if (!empty($results)): ?>
        <div class="row mt-4">
            <?php foreach ($results as $product): ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <?php 
                        // Sử dụng cùng đường dẫn ảnh như trong details.php
                        $imagePath = !empty($product['image']) ? 'backend/core/uploads/img/' . htmlspecialchars($product['image']) : 'https://via.placeholder.com/150';
                        ?>
                        <img src="<?php echo $imagePath; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text">Giá: <?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</p>
                            <p class="card-text">Mô tả: <?php 
                            $description = strip_tags($product['description'], '<br>'); // Xóa <p> nhưng giữ <br>
                            echo mb_substr($description, 0, 100) . (mb_strlen($description) > 100 ? '...' : ''); 
                            ?></p>

                            <!-- Sửa tham số trong URL từ 'id' thành 'product_id' -->
                            <a href="details.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>" class="btn btn-primary">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted mt-4">Không tìm thấy sản phẩm nào.</p>
    <?php endif; ?>
    
    <a href="index.php" class="btn btn-secondary mt-3">Quay lại trang chủ</a>
</div>

<!-- Include footer -->
<?php include_once __DIR__ . "/fontend/layouts/footer.php"; ?>

<style>
    .card-img-top {
        height: 200px;
        object-fit: cover;
    }
</style>