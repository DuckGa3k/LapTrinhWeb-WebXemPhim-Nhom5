<div class="container py-5">


<div class="category-header mb-5">
    <h1 class="text-white position-relative pb-2">
        Phim <?php echo $quocGia['Tenquocgia']; ?>
    </h1>
</div>

<?php if (!empty($dsPhim)): ?>

    <div class="row g-4">

        <?php foreach($dsPhim as $phim): ?>

            <div class="col-6 col-md-3 col-lg-2">

                <a href="<?php echo _WEB_ROOT; ?>/ChiTietPhimController/index/<?php echo $phim['Maphim']; ?>"
                   class="movie-card text-decoration-none">

                    <div class="movie-poster-wrapper">

                        <img
                            src="<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id']); ?>"
                            class="img-fluid rounded shadow-sm"
                            alt="<?php echo $phim['Tenphim']; ?>">

                        <div class="movie-overlay">
                            <i class="fas fa-play-circle"></i>
                        </div>

                    </div>

                    <div class="movie-info mt-3">

                        <h6 class="movie-title text-white text-truncate mb-0">
                            <?php echo $phim['Tenphim']; ?>
                        </h6>

                        <small class="text-muted">
                            HD | Vietsub
                        </small>

                    </div>

                </a>

            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>

    <div style="
        min-height:400px;
        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
        text-align:center;
    ">

        <i class="fas fa-film"
           style="
                font-size:80px;
                color:#4b5563;
                margin-bottom:20px;
           ">
        </i>

        <h2 style="
            color:#fff;
            font-weight:700;
            margin-bottom:10px;
        ">
            Chưa có phim nào
        </h2>

        <p style="
            color:#9ca3af;
            font-size:16px;
            max-width:500px;
        ">
            Hiện tại chưa có bộ phim nào thuộc quốc gia
            <strong style="color:#60a5fa">
                <?php echo $quocGia['Tenquocgia']; ?>
            </strong>
            trong hệ thống.
        </p>

    </div>

<?php endif; ?>
</div>
