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
   <title>Welcome to Fesata Shop</title>

   <?php include_once __DIR__ . "/styles.php"; ?>
   <style>
      .title {
         font-size: 29px; /* Tăng kích thước chữ */
         font-weight: bold;
         text-align: center;
         text-transform: uppercase;
         margin-bottom: 20px;
         font-family: 'Playfair Display', serif; /* Font chữ đẹp hơn */
         letter-spacing: 1.5px; /* Tạo khoảng cách giữa các chữ */
      }

      .newstitle {
         font-size: 15px; /* Tăng cỡ chữ tiêu đề */
         font-weight: bold;
         text-align: center; /* Căn giữa tiêu đề */
         margin-top: 5px; /* Giữ khoảng cách với ảnh */
      }

      .news-content p {
         font-size: 14px; /* Tăng kích thước chữ nội dung */
         color: #333;
      }
   </style>
</head>
<body id="home">
   <div class="wrapper">
      <?php include_once __DIR__ . "/fontend/layouts/header.php"; ?>
      <div class="container_fullwidth">
         <div class="container">
            <div class="hot-products">
               <h3 class="title"><strong>Tin Tức</strong></h3>
               <div class="row">
                  <?php
                  // Bước 1: Kết nối đến cơ sở dữ liệu
                  include_once __DIR__ . "/dbconnect.php";

                  // Bước 2: Truy vấn dữ liệu từ bảng news
                  $query = "SELECT news_id, image, title, content FROM news ORDER BY news_id DESC";
                  $result = mysqli_query($conn, $query);

                  if (mysqli_num_rows($result) > 0) {
                     $count = 0; // Biến đếm số bài viết

                     while ($row = mysqli_fetch_assoc($result)) {
                        $news_id = $row['news_id'];
                        $imagePath = "backend/core/uploads/tintuc/"; // Thư mục chứa ảnh
                        $image = !empty($row['image']) ? $imagePath . $row['image'] : 'images/no-image.png';

                        $title = htmlspecialchars($row['title']); 
                        $content = strip_tags($row['content']); // Loại bỏ tất cả thẻ HTML
                        $content = trim($content); // Xóa khoảng trắng dư thừa
                        $content = substr($content, 0, 150) . '...'; // Lấy 150 ký tự đầu tiên

                        // Mở thẻ <div class="row"> cho mỗi nhóm 3 bài viết
                        if ($count % 3 == 0) {
                           echo '<div class="row">';
                        }
                  ?>
                        <div class="col-md-4">
                           <div class="news">
                              <a href="noidungtintuc.php?news_id=<?php echo $news_id; ?>">
                                 <div class="thumbnail">
                                    <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>" style="width: 100%; height: 200px; object-fit: cover;">
                                 </div>
                                 <div class="newstitle"><strong><?php echo $title; ?></strong></div>
                              </a>
                              <div class="news-content">
                                 <?php echo $content; ?>
                              </div>
                           </div>
                        </div>
                  <?php
                        $count++;
                        // Đóng thẻ <div class="row"> sau mỗi 3 bài viết
                        if ($count % 3 == 0) {
                           echo '</div>'; 
                        }
                     }

                     // Nếu còn bài viết dư ra mà chưa đóng `row`, thì đóng nó lại
                     if ($count % 3 != 0) {
                        echo '</div>';
                     }
                  } else {
                     echo "<p>Không có tin tức nào.</p>";
                  }

                  mysqli_close($conn);
                  ?>
               </div>
            </div>
         </div>
      </div>
      <?php include_once __DIR__ . "/fontend/layouts/footer.php"; ?>
   </div>

   <?php include_once __DIR__ . "/scripts.php"; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/js/bootstrap.min.js"></script>
</body>
</html>
