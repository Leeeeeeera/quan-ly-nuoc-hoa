<?php
   include_once __DIR__ . "/styles.php";
?>
<?php
   include_once __DIR__ . "/fontend/layouts/header.php";
?>

<style>
    .about-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 20px;
        background: #fff;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .about-container h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
        font-size: 30px;
        font-weight: bold;
    }
    .about-list {
        display: flex;
        flex-direction: column;
        gap: 30px;
        margin-top: 20px;
    }
    .about-item {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
    .about-item:nth-child(even) {
        flex-direction: row-reverse;
    }
    .about-text {
        flex: 1;
    }
    .about-text h3 {
        font-size: 22px;
        color: #e67e22;
        margin-bottom: 10px;
    }
    .about-text p {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
        text-align: justify;
    }
    .about-image {
        flex: 1;
        display: flex;
        justify-content: center;
    }
    .about-image img {
        width: 100%;
        max-width: 350px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
    @media (max-width: 768px) {
        .about-item {
            flex-direction: column !important;
            text-align: center;
        }
    }
</style>

<div class="container">
    <div class="about-container">
        <h2>Về <span class="highlight">Fesata Perfume</span></h2>
        <div class="about-list">
            <!-- Mục 1 -->
            <div class="about-item">
                <div class="about-text">
                    <h3>🌟 Thương Hiệu Nước Hoa Cao Cấp</h3>
                    <p>
                        <span class="highlight">Fesata Perfume</span> là cửa hàng chuyên cung cấp nước hoa chính hãng đến từ các thương hiệu nổi tiếng toàn cầu.
                        Chúng tôi cam kết mang đến những sản phẩm chất lượng, giúp bạn tự tin tỏa sáng với hương thơm độc đáo.
                    </p>
                </div>
                <div class="about-image">
                    <img src="https://images.squarespace-cdn.com/content/v1/53883795e4b016c956b8d243/1556180336379-6Q2NSCBGQ6Y895LVE0JB/6755a278394229.5ca3ac07eb08f.jpg" alt="Nước hoa chính hãng">
                </div>
            </div>

            <!-- Mục 2 -->
            <div class="about-item">
                <div class="about-text">
                    <h3>💎 Sản Phẩm Độc Quyền & Đa Dạng</h3>
                    <p>
Chúng tôi mang đến bộ sưu tập nước hoa đa dạng dành cho cả nam, nữ và unisex.  
                        Từ những mùi hương ngọt ngào, quyến rũ đến phong cách mạnh mẽ, cá tính - tất cả đều có tại <span class="highlight">Fesata Perfume</span>.
                    </p>
                </div>
                <div class="about-image">
                    <img src="https://quatangviva.com/wp-content/uploads/2021/08/qua-tang-co-giao-y-nghia-9-2.jpg" alt="Bộ sưu tập nước hoa">
                </div>
            </div>

            <!-- Mục 3 -->
            <div class="about-item">
                <div class="about-text">
                    <h3>💖 Tư Vấn Chuyên Nghiệp</h3>
                    <p>
                        Đội ngũ nhân viên giàu kinh nghiệm của chúng tôi luôn sẵn sàng hỗ trợ, giúp bạn chọn được hương thơm phù hợp nhất với phong cách và sở thích của mình.
                    </p>
                </div>
                <div class="about-image">
                    <img src="https://www.voicespin.com/wp-content/uploads/2024/02/effective-call-center-training.png" alt="Tư vấn nước hoa">
                </div>
            </div>

            <!-- Mục 4 -->
            <div class="about-item">
                <div class="about-text">
                    <h3>🚚 Giao Hàng Nhanh Chóng</h3>
                    <p>
                        Fesata Perfume cam kết giao hàng tận nơi trên toàn quốc, đảm bảo sản phẩm đến tay khách hàng nhanh nhất với quy trình đóng gói an toàn, chuyên nghiệp.
                    </p>
                </div>
                <div class="about-image">
                    <img src="https://adminsys.topmove.vn/uploads/blog/15252327891433523883.jpg" alt="Giao hàng nước hoa">
                </div>
            </div>

            <!-- Mục 5 -->
            <div class="about-item">
                <div class="about-text">
                    <h3>💰 Chính Sách Đổi Trả & Bảo Hành</h3>
                    <p>
                        Chúng tôi mang đến chính sách đổi trả minh bạch, giúp bạn yên tâm khi mua sắm.  
                        Mọi sản phẩm đều được bảo đảm chính hãng 100% và có hỗ trợ đổi trả nếu có vấn đề về chất lượng.
                    </p>
                </div>
                <div class="about-image">
                    <img src="https://2tmobile.com/wp-content/uploads/2022/07/chinh-sach-bao-hang-doi-tra.jpg" alt="Chính sách bảo hành">
                </div>
            </div>
        </div>
    </div>
</div>

<?php
   include_once __DIR__ . "/fontend/layouts/footer.php";
?>