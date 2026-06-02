<?php
// Lấy danh sách phim từ biến $phims được controller truyền qua
$ds = $phims ?? [];
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
?>
<!-- Hero Section -->
<?php if(empty($_SESSION['user_login'])): ?>
<div class="container-fluid px-0 mb-5">
    <div class="position-relative vh-100 d-flex align-items-center" 
         style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
        <div class="container text-white">
            <h1 class="display-3 fw-bold mb-3">MovieHub</h1>
            <p class="fs-4 mb-4" style="max-width: 600px;">Trải nghiệm hàng ngàn bộ phim bom tấn, phim bộ đặc sắc và anime hấp dẫn với chất lượng cao nhất ngay tại nhà.</p>
            <div class="d-flex gap-3">
                <a href="<?php echo _WEB_ROOT; ?>/dangky" class="btn btn-primary btn-lg rounded-pill px-4">Tham gia ngay</a>
                <a href="#kham-pha" class="btn btn-outline-light btn-lg rounded-pill px-4">Khám phá</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if(!empty($_SESSION['user_login'])): ?>
<div class="container my-5" id="kham-pha">
    <div class="recommend-section">
        <h2 class="recommend-title">Phim Mới Cập Nhật</h2>
        
        <div class="recommend-grid">
        <?php if (!empty($ds)): ?>
            <?php foreach ($ds as $phim): ?>
                <!-- Thẻ card phim -->
                <a href="<?php echo _WEB_ROOT;?>/chitietphim/index/<?php echo $phim['Maphim']; ?>" class="recommend-card">
                    <div class="poster-wrapper">
                        <!-- Ảnh poster nằm trên - Sử dụng poster_url từ Cloudinary -->
                        <img src="<?php echo !empty($phim['poster_url']) ? $phim['poster_url'] : ''; ?>" 
                             alt="<?php echo htmlspecialchars($phim['Tenphim']); ?>" 
                             loading="lazy">
                    </div>
                    <!-- Tên phim hiển thị dưới ảnh -->
                    <div class="recommend-name"><?php echo htmlspecialchars($phim['Tenphim']); ?></div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="w-100">
                <p class="text-white-50 italic text-center py-5">Hệ thống đang cập nhật danh sách phim mới...</p>
            </div>
        <?php endif; ?>
        </div> <!-- recommend-grid -->
    </div>
</div> <!-- container -->
<?php endif; ?>

<style>
    /* Hiệu ứng phóng to poster khi di chuột vào */
    .recommend-card:hover img { transform: scale(1.05); transition: transform 0.3s ease; }
    .recommend-card img { border: 1px solid rgba(255,255,255,0.1); transition: transform 0.3s ease; }
    /* Hiệu ứng đổi màu tên phim */
    .recommend-card:hover .recommend-name { color: #f4d06f; transition: color 0.3s; }
</style>
