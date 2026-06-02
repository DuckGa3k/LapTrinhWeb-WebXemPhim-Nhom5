<?php
$videoUrl = "";
$diemTB = $diemTB['DiemTB'] ?? 0;
$soDanhGia = $soDanhGia['Tong'] ?? 0;

if (!empty($tapHienTai['video_public_id'])) {
    $videoUrl = CloudinaryHelper::getVideoUrl($tapHienTai['video_public_id']);
}
?>
<!-- MODAL ĐÁNH GIÁ -->
<div class="rating-modal" id="ratingModal">

    <div class="rating-box">

        <button
            type="button"
            class="rating-close"
            id="closeRatingModal">

            ×

        </button>

        <h3 class="rating-title">
            Đánh giá phim
        </h3>

        <div class="rating-summary">

            <span class="rating-average">
                <?php echo $diemTB; ?>
            </span>

            <span>/ 5</span>

            <span class="rating-count">
                (<?php echo $soDanhGia; ?> đánh giá)
            </span>

        </div>

        <!-- STAR -->
        <div class="rating-stars">

            <i class="fa-regular fa-star star" data-value="1"></i>
            <i class="fa-regular fa-star star" data-value="2"></i>
            <i class="fa-regular fa-star star" data-value="3"></i>
            <i class="fa-regular fa-star star" data-value="4"></i>
            <i class="fa-regular fa-star star" data-value="5"></i>

        </div>

        <div class="rating-text">

            Chọn số sao đánh giá
        </div>

        <textarea
            id="ratingContent"
            class="rating-content"
            placeholder="Nhận xét của bạn (không bắt buộc)"></textarea>

        <div class="rating-footer">

            <button
                type="button"
                id="submitRating"
                class="rating-submit">

                Gửi đánh giá

            </button>

        </div>

    </div>

</div>
<input
    type="hidden"
    id="movieId"
    value="<?php echo $phim['Maphim']; ?>">
<!-- MODAL BÁO LỖI -->
<div class="rating-modal" id="reportModal">

    <div class="rating-box">

        <button
            type="button"
            class="rating-close"
            id="closeReportModal">

            ×

        </button>

        <h3 class="rating-title">
            Báo lỗi phim
        </h3>

        <textarea
            id="reportContent"
            class="rating-content"
            placeholder="Mô tả lỗi gặp phải..."></textarea>

        <div class="rating-footer">

            <button
                type="button"
                id="submitReport"
                class="rating-submit">

                Gửi báo lỗi

            </button>

        </div>

    </div>

</div>

<input
    type="hidden"
    id="tapId"
    value="<?php echo $tapHienTai['Matapphim']; ?>">
<div class="watch-container container-fluid px-0">

    <!-- VIDEO -->
    <div class="video-wrapper">

        <!-- <video
            class="movie-player"
            controls
            autoplay
            width="100%"
            poster="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']); ?>">

            <source src="<?php echo $videoUrl; ?>" type="video/mp4">

        </video> -->

        <video id="player" playsinline controls data-poster="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']); ?>">
            <source src="<?php echo $videoUrl; ?>" type="video/mp4" />
        </video>

    </div>

    <!-- ACTION BAR -->
    <div class="player-actions">

        <button class="action-btn">
            <i class="fa-solid fa-heart"></i>
            Yêu thích
        </button>

        <button class="action-btn">
            <i class="fa-solid fa-plus"></i>
            Thêm vào
        </button>

        <button class="action-btn share-btn">
            <i class="fa-solid fa-share-nodes"></i>
            Chia sẻ
        </button>

        <button class="action-btn report-btn">
            <i class="fa-solid fa-flag"></i>
            Báo lỗi
        </button>

    </div>

    <!-- CONTENT -->
    <div class="watch-content container-fluid">

        <div class="row">

            <!-- LEFT -->
            <div class="col-lg-9">

                <!-- MOVIE INFO -->
                <div class="movie-info-box">

                    <div class="row">

                        <!-- INFO LEFT -->
                        <div class="col-lg-9">

                            <div class="d-flex gap-4">

                                <!-- POSTER -->
                                <img
                                    class="watch-poster"
                                    src="<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id']); ?>"
                                    alt="poster">

                                <!-- CONTENT -->
                                <div class="flex-grow-1">

                                    <!-- TITLE -->
                                    <h2 class="watch-title">
                                        <?php echo $phim['Tenphim']; ?>
                                    </h2>

                                    <!-- SUBTITLE -->
                                    <div class="watch-subtitle">
                                        <?php echo $phim['Tenkhac']; ?>
                                    </div>

                                    <!-- META -->
                                    <div class="movie-meta">

                                        <span class="meta-item imdb">
                                            IMDb <?php echo $phim['IMDb'] ?? '0.0'; ?>
                                        </span>

                                        <span class="meta-item">
                                            <i class="fa-solid fa-eye"></i>
                                            <?php echo number_format($phim['Soluotxem']); ?> lượt xem
                                        </span>

                                        <span class="meta-item">
                                            T16
                                        </span>

                                        <span class="meta-item">
                                            <?php echo $phim['Namsanxuat']; ?>
                                        </span>

                                        <span class="meta-item">
                                            Phần 1
                                        </span>

                                        <span class="meta-item">
                                            Tập <?php echo $tapHienTai['Sotapphim']; ?>
                                        </span>

                                    </div>

                                    <!-- GENRES -->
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

                                        <i class="fa-solid fa-circle-check"></i>

                                        Đã cập nhật:
                                        Tập <?php echo $tapHienTai['Sotapphim']; ?>

                                    </div>

                                    <!-- DESCRIPTION -->
                                    <div class="movie-description">

                                        <?php echo $phim['Gioithieu']; ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- INFO RIGHT -->
                        <div class="col-lg-3">

                            <div class="movie-actions-right">

                               <button
    class="info-action-btn"
    id="openRatingModal">

    <i class="fa-solid fa-star"></i>

    <span>
        <?php echo $diemTB; ?>/5
    </span>

    <small>
        <?php echo $soDanhGia; ?> đánh giá
    </small>

</button>
                                <a href="#binhluan" class="info-action-btn">

                                    <i class="fa-solid fa-comment"></i>

                                    <span>Bình luận</span>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- EPISODES -->
                <div class="episode-box">

                    <div class="episode-list">

                        <?php foreach ($dsTap as $tap): ?>

                            <a
                                href="<?php echo _WEB_ROOT; ?>/XemPhimController/index/<?php echo $phim['Maphim']; ?>/<?php echo $tap['Matapphim']; ?>"
                                class="episode-btn <?php echo ($tap['Matapphim'] == $tapHienTai['Matapphim']) ? 'active' : ''; ?>">

                                <i class="fa-solid fa-play"></i>

                                Tập <?php echo $tap['Sotapphim']; ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- COMMENT -->
                <div id="binhluan" class="comment-box">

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

            <!-- RIGHT -->
            <div class="col-lg-3">

                <div class="recommend-box">

    <div class="recommend-header">

        <h3 class="recommend-title">
            <i class="fa-solid fa-fire"></i>
            Phim đề xuất
        </h3>

        <a
            href="<?php echo _WEB_ROOT; ?>/DanhSachPhimController"
            class="recommend-all">

            Xem tất cả

        </a>

    </div>

    <?php foreach ($phimDeXuat as $item): ?>

        <a
            href="<?php echo _WEB_ROOT; ?>/ChiTietPhimController/index/<?php echo $item['Maphim']; ?>"
            class="recommend-item">

            <div class="recommend-thumb">

                <img
                    src="<?php echo CloudinaryHelper::getImageUrl($item['poster_public_id']); ?>"
                    alt="poster">

                <span class="recommend-quality">
                    HD
                </span>

            </div>

            <div class="recommend-content">

                <div class="recommend-name">
                    <?php echo $item['Tenphim']; ?>
                </div>

                <div class="recommend-rating">

                    <i class="fa-solid fa-star"></i>

                    <?php echo $item['IMDb'] ?? '0.0'; ?>

                </div>

            </div>

        </a>

    <?php endforeach; ?>

</div>

            </div>

        </div>

    </div>

</div>

