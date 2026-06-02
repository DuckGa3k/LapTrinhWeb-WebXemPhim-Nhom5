<?php
$phim = $phim ?? [];
$tapPhim = $tapPhim ?? [];
$theLoai = $theLoai ?? [];
$phimDeXuat = $phimDeXuat ?? [];
?>

<section class="chi-tiet-phim">

    <!-- BANNER -->
    <div class="movie-banner">

        <img
            class="banner-img"
            src="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']); ?>"
            alt="banner">

        <div class="banner-overlay"></div>

    </div>

    <!-- CONTENT -->
    <div class="container movie-wrapper">

        <div class="movie-box">

            <!-- LEFT -->
            <div class="movie-left">

                <!-- POSTER -->
                <div class="poster-box">

                    <img
                        src="<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id']); ?>"
                        alt="<?php echo $phim['Tenphim']; ?>">

                </div>

                <!-- INFO -->
                <div class="movie-info">

                    <h1 class="movie-title">
                        <?php echo $phim['Tenphim']; ?>
                    </h1>

                    <p class="movie-sub-title">
                        <?php echo $phim['Tenkhac']; ?>
                    </p>

                    <!-- META -->
                    <div class="movie-meta">

                        <span class="imdb">IMDb <?php echo $phim['IMDb']; ?></span>

                        <span>T16</span>
                        <span>
                            <?php echo $phim['Namsanxuat']; ?>
                        </span>

                        <span>Phần 1</span>

                        <?php if ($phim['Dangphim'] == 1): ?>

                            <span>
                                <?php echo count($tapPhim); ?>/<?php echo $phim['Sotapdukien']; ?> tập
                            </span>

                        <?php else: ?>

                            <span>Full HD</span>

                        <?php endif; ?>

                    </div>

                    <!-- CATEGORY -->
                    <div class="movie-category">

                        <?php foreach ($theLoai as $item): ?>

                            <a
                                href="<?php echo _WEB_ROOT; ?>/TheLoaiController/index/<?php echo $item['Matheloai']; ?>"
                                class="genre-item">

                                <?php echo $item['Tentheloai']; ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                    <!-- STATUS -->
                    <div class="movie-status">

                        <i class="fas fa-check-circle"></i>

                        <?php if ($phim['Dangphim'] == 1): ?>

                            Đã cập nhật:
                            <?php echo count($tapPhim); ?> tập

                        <?php else: ?>

                            Phim lẻ Full HD

                        <?php endif; ?>

                    </div>

                    <!-- DESCRIPTION -->
                    <div class="movie-description">

                        <h3>Giới thiệu:</h3>

                        <p>
                            <?php echo $phim['Gioithieu']; ?>
                        </p>

                    </div>

                    <!-- EXTRA -->
                    <div class="movie-extra">

                        <div class="extra-item">
                            <span>Thời lượng:</span>
                            <?php echo $phim['Thoiluong'] ?? 'Đang cập nhật'; ?>
                        </div>

                        <div class="extra-item">
                            <span>Quốc gia:</span>
                            <?php echo $phim['Tenquocgia'] ?? 'Đang cập nhật'; ?>
                        </div>

                        <div class="extra-item">
                            <span>Năm:</span>
                            <?php echo $phim['Namsanxuat']; ?>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="movie-right">

                <!-- ACTION -->
                <div class="movie-action">

                    <a href="<?php echo _WEB_ROOT; ?>/XemPhimController/index/<?php echo $phim['Maphim']; ?>"
                        class="btn-watch">

                        <i class="fas fa-play"></i>

                        Xem Ngay

                    </a>

                    <a href="#" class="action-btn">
                        <i class="fas fa-heart"></i>
                        <span>Yêu thích</span>
                    </a>

                    <a href="#" class="action-btn">
                        <i class="fas fa-plus"></i>
                        <span>Thêm vào</span>
                    </a>

                    <a href="#" class="action-btn share-btn">
                        <i class="fas fa-share"></i>
                        <span>Chia sẻ</span>
                    </a>

                </div>

                <!-- TAB -->
                <div class="movie-tab">

                    <button class="tab-btn active" data-tab="episode">
                        Tập phim
                    </button>

                    <button class="tab-btn" data-tab="gallery">
                        Gallery
                    </button>

                    <button class="tab-btn" data-tab="recommend">
                        Đề xuất
                    </button>

                </div>

                <!-- =========================
                     TAB EPISODE
                ========================== -->

                <div class="tab-content active" id="episode">

                    <!-- NOTICE -->
                    <div class="movie-notice">

                        <i class="fas fa-bell"></i>

                        Tập mới sẽ được cập nhật sớm nhất 😘

                    </div>

                    <!-- SERVER -->
                    <div class="server-box">

                        <div class="server-left">

                            <i class="fas fa-bars"></i>

                            Phần 1

                        </div>

                        <div class="server-right">

                            Vietsub #1

                        </div>

                    </div>

                    <!-- EPISODES -->
                    <div class="episode-list">

                        <?php if ($phim['Dangphim'] == 1): ?>

                            <?php foreach ($tapPhim as $tap): ?>

                                <a href="<?php echo _WEB_ROOT; ?>/XemPhimController/index/<?php echo $phim['Maphim']; ?>/<?php echo $tap['Matapphim']; ?>" class="episode-item">

                                    <i class="fas fa-play"></i>

                                    Tập <?php echo $tap['Sotapphim']; ?>

                                </a>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <a href="<?php echo _WEB_ROOT; ?>/XemPhimController/index/<?php echo $phim['Maphim']; ?>/<? php; ?>" class="episode-item movie-full">

                                <i class="fas fa-play"></i>

                                Full HD

                            </a>

                        <?php endif; ?>

                    </div>

                    <!-- COMMENT -->
                    <div class="comment-box">

                        <h3 class="comment-title">

                            <i class="fas fa-comments"></i>

                            Bình luận (0)

                        </h3>

                        <div class="comment-login">
                            Vui lòng <a href="#">đăng nhập</a> để tham gia bình luận.
                        </div>

                        <textarea
                            placeholder="Viết bình luận..."
                            class="comment-input"></textarea>

                        <div class="comment-action">

                            <button class="comment-btn">
                                Gửi
                            </button>

                        </div>

                    </div>

                </div>

                <!-- =========================
                     TAB ĐỀ XUẤT
                ========================== -->

                <div class="tab-content" id="recommend">

                    <div class="recommend-section">

                        <h3 class="recommend-title">
                            Có thể bạn sẽ thích
                        </h3>

                        <div class="recommend-grid">

                            <?php foreach ($phimDeXuat as $item): ?>

                                <a
                                    href="http://localhost/LapTrinhWeb-WebXemPhim-Nhom5/ChiTietPhimController/index/<?php echo $item['Maphim']; ?>"
                                    class="recommend-card">

                                    <img
                                        src="<?php echo CloudinaryHelper::getImageUrl($item['poster_public_id']); ?>"
                                        alt="<?php echo $item['Tenphim']; ?>">

                                    <div class="recommend-name">
                                        <?php echo $item['Tenphim']; ?>
                                    </div>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<script>
    const shareBtn = document.querySelector(".share-btn");

    shareBtn.addEventListener("click", () => {

        navigator.clipboard.writeText(window.location.href);

        alert("Đã sao chép link!");

    });
    const tabs = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {

        tab.addEventListener("click", () => {

            tabs.forEach(btn => {
                btn.classList.remove("active");
            });

            contents.forEach(content => {
                content.classList.remove("active");
            });

            tab.classList.add("active");

            const target = tab.dataset.tab;

            const activeContent = document.getElementById(target);

            if (activeContent) {
                activeContent.classList.add("active");
            }

        });

    });
</script>