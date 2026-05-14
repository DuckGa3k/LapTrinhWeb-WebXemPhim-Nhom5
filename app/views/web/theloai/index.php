<div class="container py-5">
    <div class="category-header mb-5">
        <h1 class="text-white position-relative pb-2">
            Phim <?php echo $theLoai['Tentheloai']; ?>
        </h1>
    </div>

    <div class="row g-4"> <!-- g-4 giúp khoảng cách giữa các card đều hơn -->
        <?php foreach($dsPhim as $phim): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="<?php echo _WEB_ROOT; ?>/ChiTietPhimController/index/<?php echo $phim['Maphim']; ?>" 
                   class="movie-card text-decoration-none">
                    
                    <div class="movie-poster-wrapper">
                        <img src="<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id']); ?>" 
                             class="img-fluid rounded shadow-sm" 
                             alt="<?php echo $phim['Tenphim']; ?>">
                        
                        <!-- Overlay khi hover (tùy chọn: có thể thêm icon Play) -->
                        <div class="movie-overlay">
                             <i class="fas fa-play-circle"></i>
                        </div>
                    </div>

                    <div class="movie-info mt-3">
                        <h6 class="movie-title text-white text-truncate mb-0">
                            <?php echo $phim['Tenphim']; ?>
                        </h6>
                        <small class="text-muted">HD | Vietsub</small>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>