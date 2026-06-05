<?php
$phim = $phim ?? [];
$tapPhim = $tapPhim ?? [];
$theLoai = $theLoai ?? [];
$phimDeXuat = $phimDeXuat ?? [];
$dsBinhLuan = $dsBinhLuan ?? [];
$tongBinhLuan = $tongBinhLuan ?? 0;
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

                        <h3>
                            <i class="fas fa-circle-info"></i>
                            Giới thiệu
                        </h3>

                        <p>
                            <?php echo $phim['Gioithieu']; ?>
                        </p>

                    </div>

                    <!-- EXTRA -->
                    <div class="movie-extra">

                        <div class="extra-item">
                            <div class="extra-icon blue">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <div class="extra-content">
                                <span>Thời lượng</span>
                                <strong>
                                    <?php echo $phim['Thoiluong'] ?? 'Đang cập nhật'; ?> phút
                                </strong>
                            </div>
                        </div>

                        <div class="extra-item">
                            <div class="extra-icon green">
                                <i class="fas fa-globe"></i>
                            </div>

                            <div class="extra-content">
                                <span>Quốc gia</span>
                                <strong>
                                    <?php echo $phim['Tenquocgia'] ?? 'Đang cập nhật'; ?>
                                </strong>
                            </div>
                        </div>

                        <div class="extra-item">
                            <div class="extra-icon purple">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <div class="extra-content">
                                <span>Năm phát hành</span>
                                <strong>
                                    <?php echo $phim['Namsanxuat']; ?>
                                </strong>
                            </div>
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

                    <a href="#"
                        class="action-btn favorite-btn <?= $daYeuThich ? 'active' : '' ?>">
                        <i class="fas fa-heart"></i>
                        <span>Yêu thích</span>
                    </a>

                    <a href="#" class="action-btn watchlist-btn">
                        <i class="fas fa-plus"></i>
                        <span>Watchlist</span>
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

                            <a href="<?php echo _WEB_ROOT; ?>/XemPhimController/index/<?php echo $phim['Maphim']; ?>" class="episode-item movie-full">

                                <i class="fas fa-play"></i>
                                Full HD

                            </a>

                        <?php endif; ?>

                    </div>

                    <!-- COMMENT -->

                    <div class="comment-box">

                        <h3 class="comment-title">
                            <i class="fas fa-comments"></i>
                            Bình luận (
                            <span id="comment-count">
                                <?php echo $tongBinhLuan ?? 0; ?>
                            </span>
                            )
                        </h3>

                        <?php if (!isset($_SESSION['user_login'])): ?>

                            <div class="comment-login">
                                Vui lòng
                                <a href="<?php echo _WEB_ROOT; ?>/DangNhapController">
                                    đăng nhập
                                </a>
                                để tham gia bình luận.
                            </div>

                        <?php endif; ?>

                        <textarea
                            placeholder="Viết bình luận..."
                            class="comment-input"
                            id="commentContent"
                            <?php echo !isset($_SESSION['user_login']) ? 'disabled' : ''; ?>></textarea>

                        <div class="comment-action">

                            <button
                                class="comment-btn"
                                id="submitComment"
                                <?php echo !isset($_SESSION['user_login']) ? 'disabled' : ''; ?>>

                                Gửi

                            </button>

                        </div>

                    </div>

                    <!-- DANH SÁCH BÌNH LUẬN -->

                    <div class="comment-list">

                        <?php if (!empty($dsBinhLuan)): ?>

                            <?php foreach ($dsBinhLuan as $bl): ?>

                                <?php if (empty($bl['Mabinhluancha'])): ?>

                                    <div class="comment-item">

                                        <div class="comment-avatar">

                                            <?php if (!empty($bl['Avatar'])): ?>

                                                <img
                                                    src="<?php echo CloudinaryHelper::getImageUrl($bl['Avatar']); ?>"
                                                    alt="avatar">

                                            <?php else: ?>

                                                <img
                                                    src="https://ui-avatars.com/api/?name=<?php echo urlencode($bl['Tenhienthi']); ?>&background=3b82f6&color=fff"
                                                    alt="avatar">

                                            <?php endif; ?>

                                        </div>

                                        <div class="comment-content">

                                            <div class="comment-header">

                                                <span class="comment-user">
                                                    <?php echo htmlspecialchars($bl['Tenhienthi']); ?>
                                                </span>

                                                <span class="comment-time">
                                                    <?php echo $bl['Ngaytao']; ?>
                                                </span>

                                            </div>

                                            <div class="comment-text">
                                                <?php echo nl2br(htmlspecialchars($bl['Noidung'])); ?>
                                            </div>

                                            <?php
                                            // Tính số lượng phản hồi (reply) trước để chuẩn bị render nút
                                            $soReply = 0;
                                            foreach ($dsBinhLuan as $reply) {
                                                if ($reply['Mabinhluancha'] == $bl['Mabinhluan']) {
                                                    $soReply++;
                                                }
                                            }
                                            ?>

                                            <div class="comment-actions">

                                                <button class="reply-btn"
                                                    data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                    <i class="fas fa-reply"></i>
                                                    Trả lời
                                                </button>

                                                <button
                                                    class="like-btn <?php echo !empty($bl['DaLike']) ? 'liked' : ''; ?>"
                                                    data-id="<?php echo $bl['Mabinhluan']; ?>">

                                                    <i class="fas fa-thumbs-up"></i>

                                                    <span class="like-count">
                                                        <?php echo $bl['TongLike'] ?? 0; ?>
                                                    </span>

                                                </button>

                                                <?php if ($soReply > 0): ?>
                                                    <button
                                                        class="toggle-replies-btn"
                                                        data-id="<?php echo $bl['Mabinhluan']; ?>">

                                                        <i class="fas fa-chevron-down"></i>

                                                        <span class="toggle-text">
                                                            Xem <?php echo $soReply; ?> phản hồi
                                                        </span>

                                                    </button>
                                                <?php endif; ?>

                                                <div class="comment-menu">

                                                    <button
                                                        class="comment-menu-btn"
                                                        type="button">

                                                        <i class="fas fa-ellipsis"></i>

                                                    </button>

                                                    <div class="comment-dropdown">

                                                        <?php if (
                                                            isset($_SESSION['user_login']) &&
                                                            $_SESSION['user_login']['Manguoidung']
                                                            == $bl['Manguoidung']
                                                        ): ?>

                                                            <button
                                                                class="edit-comment-btn"
                                                                data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                                <i class="fas fa-pen"></i>
                                                                Sửa
                                                            </button>

                                                            <button
                                                                class="delete-comment-btn"
                                                                data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                                <i class="fas fa-trash"></i>
                                                                Xóa
                                                            </button>

                                                        <?php else: ?>

                                                            <button
                                                                class="report-comment-btn"
                                                                data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                                <i class="fas fa-flag"></i>
                                                                Báo cáo bình luận

                                                            </button>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>

                                            </div>
                                            <!-- REPLY LIST -->

                                            <div
                                                class="comment-children"
                                                id="children-<?php echo $bl['Mabinhluan']; ?>"
                                                style="display:none;">

                                                <?php foreach ($dsBinhLuan as $reply): ?>

                                                    <?php if ($reply['Mabinhluancha'] == $bl['Mabinhluan']): ?>

                                                        <div class="reply-item">

                                                            <div class="comment-avatar">

                                                                <?php if (!empty($reply['Avatar'])): ?>

                                                                    <img
                                                                        src="<?php echo CloudinaryHelper::getImageUrl($reply['Avatar']); ?>"
                                                                        alt="avatar">

                                                                <?php else: ?>

                                                                    <img
                                                                        src="https://ui-avatars.com/api/?name=<?php echo urlencode($reply['Tenhienthi']); ?>&background=6366f1&color=fff"
                                                                        alt="avatar">

                                                                <?php endif; ?>

                                                            </div>

                                                            <div class="comment-content">

                                                                <div class="comment-header">

                                                                    <span class="comment-user">
                                                                        <?php echo htmlspecialchars($reply['Tenhienthi']); ?>
                                                                    </span>

                                                                    <span class="comment-time">
                                                                        <?php echo $reply['Ngaytao']; ?>
                                                                    </span>

                                                                </div>

                                                                <div class="comment-text">
                                                                    <?php echo nl2br(htmlspecialchars($reply['Noidung'])); ?>
                                                                </div>
                                                                <div class="comment-actions">

                                                                    <button
                                                                        class="like-btn <?php echo !empty($reply['DaLike']) ? 'liked' : ''; ?>"
                                                                        data-id="<?php echo $reply['Mabinhluan']; ?>">

                                                                        <i class="fas fa-thumbs-up"></i>

                                                                        <span class="like-count">
                                                                            <?php echo $reply['TongLike'] ?? 0; ?>
                                                                        </span>

                                                                    </button>

                                                                    <div class="comment-menu">

                                                                        <button
                                                                            class="comment-menu-btn"
                                                                            type="button">

                                                                            <i class="fas fa-ellipsis"></i>

                                                                        </button>

                                                                        <div class="comment-dropdown">

                                                                            <?php if (
                                                                                isset($_SESSION['user_login']) &&
                                                                                $_SESSION['user_login']['Manguoidung']
                                                                                == $reply['Manguoidung']
                                                                            ): ?>

                                                                                <button
                                                                                    class="edit-comment-btn"
                                                                                    data-id="<?php echo $reply['Mabinhluan']; ?>">
                                                                                    <i class="fas fa-pen"></i>
                                                                                    Sửa
                                                                                </button>

                                                                                <button
                                                                                    class="delete-comment-btn"
                                                                                    data-id="<?php echo $reply['Mabinhluan']; ?>">
                                                                                    <i class="fas fa-trash"></i>
                                                                                    Xóa
                                                                                </button>

                                                                            <?php else: ?>

                                                                                <button
                                                                                    class="report-comment-btn"
                                                                                    data-id="<?php echo $reply['Mabinhluan']; ?>">
                                                                                    <i class="fas fa-flag"></i>
                                                                                    Báo cáo bình luận
                                                                                </button>

                                                                            <?php endif; ?>

                                                                        </div>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    <?php endif; ?>

                                                <?php endforeach; ?>

                                            </div>

                                            <!-- REPLY FORM -->

                                            <div
                                                class="reply-form"
                                                id="reply-form-<?php echo $bl['Mabinhluan']; ?>"
                                                style="display:none;">

                                                <textarea
                                                    class="reply-input"
                                                    placeholder="Nhập phản hồi..."></textarea>

                                                <button
                                                    class="send-reply-btn"
                                                    data-parent="<?php echo $bl['Mabinhluan']; ?>">

                                                    Gửi

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="empty-comment">
                                Chưa có bình luận nào.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>
                <!-- =========================
     TAB GALLERY
========================== -->

                <div class="tab-content" id="gallery">
                    <div class="gallery-section">

                        <h3 class="recommend-title">
                            Videos
                        </h3>

                        <?php if (!empty($phim['trailer_public_id'])): ?>

                            <div style="margin-bottom:30px;">

                                <video
                                    controls
                                    width="260"
                                    poster="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']); ?>">

                                    <source
                                        src="<?php echo CloudinaryHelper::getVideoUrl($phim['trailer_public_id']); ?>"
                                        type="video/mp4">

                                </video>

                                <div style="margin-top:10px;color:#fff;">
                                    Trailer
                                </div>

                            </div>

                        <?php endif; ?>

                        <h3 class="recommend-title">
                            Ảnh
                        </h3>

                        <div style="
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:12px;
    ">

                            <?php for ($i = 0; $i < 5; $i++): ?>

                                <img
                                    src="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']); ?>"
                                    alt="<?php echo $phim['Tenphim']; ?>"
                                    style="
                    width:100%;
                    height:220px;
                    object-fit:cover;
                    border-radius:10px;
                ">

                            <?php endfor; ?>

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
<div id="toast"></div>
<div class="report-modal" id="reportCommentModal">

    <div class="report-modal-content">

        <button
            class="close-report-modal">

            ×

        </button>

        <h2>
            Báo cáo bình luận
        </h2>

        <textarea
            id="reportCommentContent"
            placeholder="Nhập lý do báo cáo..."></textarea>

        <button
            id="submitReportComment">

            Gửi báo cáo

        </button>

    </div>

</div>
<script>
    const WEB_ROOT = "<?= _WEB_ROOT ?>";
    const MA_PHIM = "<?= $phim['Maphim']; ?>";
</script>