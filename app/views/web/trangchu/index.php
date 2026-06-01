<?php
$ds = $sub_content['phims'] ?? [];
?>
<!-- Hero Section -->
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

<div class="container py-4" id="kham-pha">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="text-white fw-bold mb-0">Phim Mới Cập Nhật</h2>
        <a href="#" class="text-primary text-decoration-none">Xem tất cả <i class="fas fa-chevron-right ms-1"></i></a>
    </div>

    <div class="row g-4">
        <!-- Nếu có dữ liệu phim thì lặp ở đây, hiện tại hiển thị thông báo -->
        <?php if(empty($ds)): ?>
            <div class="col-12">
                <p class="text-white-50 italic">Hệ thống đang cập nhật danh sách phim mới...</p>
            </div>
        <?php endif; ?>
    </div>
</div>
