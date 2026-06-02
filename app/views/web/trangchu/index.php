<?php
$ds = $sub_content['phims'] ?? [];
?>
<!-- Hero Section -->
 <?php if(empty($_SESSION['user_login'])): ?>
<div class="container-fluid px-0 mb-5">
    <div class="position-relative vh-100 d-flex align-items-center" 
         style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
         <
        <div class="container text-white">
            <h1 class="display-3 fw-bold mb-3">MovieHub</h1>
            <p class="fs-4 mb-4" style="max-width: 600px;">Trải nghiệm hàng ngàn bộ phim bom tấn, phim bộ đặc sắc và anime hấp dẫn với chất lượng cao nhất ngay tại nhà.</p>
            <div class="d-flex gap-3">
                <a href="<?php echo _WEB_ROOT; ?>/dangky" class="btn btn-primary btn-lg rounded-pill px-4">Tham gia ngay</a>
                <a href="#kham-pha" class="btn btn-outline-light btn-lg rounded-pill px-4">Khám phá</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if(!empty($_SESSION['user_login'])): ?>
<div class="container py-4" id="kham-pha">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="text-white fw-bold mb-0">Phim Mới Cập Nhật</h2>
        <a href="<?php echo _WEB_ROOT; ?>/trangchu/index" class="text-primary text-decoration-none">Xem thêm <i class="fas fa-chevron-right ms-1"></i></a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4">
        <?php if (!empty($ds)): ?>
            <?php foreach ($ds as $phim): ?>
                <div class="col">
                    <a href="<?php echo _WEB_ROOT; ?>/chitietphim/index/<?php echo $phim['Maphim']; ?>" class="text-decoration-none">
                        <div class="card h-100 bg-transparent border-0 movie-card">
                            <div class="position-relative overflow-hidden rounded-3 shadow">
                                <img src="<?php echo $phim['thumbnail_url']; ?>" class="card-img-top" alt="<?php echo $phim['Tenphim']; ?>" 
                                     style="aspect-ratio: 2/3; object-fit: cover; transition: transform 0.3s;">
                                <div class="position-absolute top-0 end-0 p-2">
                                    <span class="badge bg-primary"><?php echo $phim['Namsanxuat']; ?></span>
                                </div>
                                <div class="movie-overlay position-absolute bottom-0 start-0 w-100 p-2 text-center" 
                                     style="background: linear-gradient(transparent, rgba(0,0,0,0.8)); opacity: 0; transition: 0.3s;">
                                    <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Xem ngay</button>
                                </div>
                            </div>
                            <div class="card-body px-0 pt-2">
                                <h6 class="text-white text-truncate mb-0"><?php echo $phim['Tenphim']; ?></h6>
                                <small class="text-white-50 small"><?php echo ($phim['Dangphim'] == 1) ? 'Phim bộ' : 'Phim lẻ'; ?></small>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-white-50 italic text-center py-5">Hệ thống đang cập nhật danh sách phim mới...</p>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<style>
    .movie-card:hover img { transform: scale(1.1); }
    .movie-card:hover .movie-overlay { opacity: 1 !important; }
    .card-img-top { border: 1px solid rgba(255,255,255,0.1); }
</style>
