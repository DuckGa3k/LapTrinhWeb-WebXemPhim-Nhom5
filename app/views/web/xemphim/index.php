<?php
$videoUrl = "";
$diemTB = $diemTB['DiemTB'] ?? 0;
$soDanhGia = $soDanhGia['Tong'] ?? 0;

if (!empty($tapHienTai['video_public_id'])) {
    $videoUrl = CloudinaryHelper::getVideoUrl($tapHienTai['video_public_id']);
}
?>
<div class="rating-modal" id="ratingModal">
    <div class="rating-box">
        <button type="button" class="rating-close" id="closeRatingModal">×</button>
        <h3 class="rating-title">Đánh giá phim</h3>
        <div class="rating-summary">
            <span class="rating-average"><?php echo $diemTB; ?></span>
            <span>/ 5</span>
            <span class="rating-count">(<?php echo $soDanhGia; ?> đánh giá)</span>
        </div>
        <div class="rating-stars">
            <i class="fa-regular fa-star star" data-value="1"></i>
            <i class="fa-regular fa-star star" data-value="2"></i>
            <i class="fa-regular fa-star star" data-value="3"></i>
            <i class="fa-regular fa-star star" data-value="4"></i>
            <i class="fa-regular fa-star star" data-value="5"></i>
        </div>
        <div class="rating-text">Chọn số sao đánh giá</div>
        <textarea id="ratingContent" class="rating-content" placeholder="Nhận xét của bạn (không bắt buộc)"></textarea>
        <div class="rating-footer">
            <button type="button" id="submitRating" class="rating-submit">Gửi đánh giá</button>
        </div>
    </div>
</div>

<input type="hidden" id="movieId" value="<?php echo $phim['Maphim'] ?? ''; ?>">

<div class="rating-modal" id="reportModal">
    <div class="rating-box">
        <button type="button" class="rating-close" id="closeReportModal">×</button>
        <h3 class="rating-title">Báo lỗi phim</h3>
        <textarea id="reportContent" class="rating-content" placeholder="Mô tả lỗi gặp phải..."></textarea>
        <div class="rating-footer">
            <button type="button" id="submitReport" class="rating-submit">Gửi báo lỗi</button>
        </div>
    </div>
</div>

<input type="hidden" id="tapId" value="<?php echo $tapHienTai['Matapphim'] ?? ''; ?>">

<div class="watch-container container-fluid px-0">
    <div class="video-wrapper">
        <video id="player" playsinline controls data-poster="<?php echo CloudinaryHelper::getImageUrl($phim['thumbnail_public_id'] ?? ''); ?>">
            <source src="<?php echo $videoUrl; ?>" type="video/mp4" />
        </video>
    </div>

    <div class="player-actions">
        <a class="action-btn favorite-btn <?php echo !empty($daYeuThich) ? 'active' : ''; ?>">
            <i class="fa-solid fa-heart"></i> Yêu thích
        </a>
        <a class="action-btn watchlist-btn">
            <i class="fa-solid fa-plus"></i> Watchlist
        </a>
        <button class="action-btn share-btn">
            <i class="fa-solid fa-share-nodes"></i> Chia sẻ
        </button>
        <button class="action-btn report-btn">
            <i class="fa-solid fa-flag"></i> Báo lỗi
        </button>
    </div>

    <div class="watch-content container-fluid">
        <div class="row">
            <div class="col-lg-9">
                <div class="movie-info-box" style="--backdrop-url: url('<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id'] ?? ''); ?>');">
                    <div class="row align-items-stretch position-relative" style="z-index: 2;">

                        <div class="col-lg-9">
                            <div class="d-flex gap-4">
                                <img class="watch-poster" src="<?php echo CloudinaryHelper::getImageUrl($phim['poster_public_id'] ?? ''); ?>" alt="poster">
                                <div class="flex-grow-1">
                                    <h2 class="watch-title"><?php echo $phim['Tenphim'] ?? ''; ?></h2>
                                    <div class="watch-subtitle"><?php echo $phim['Tenkhac'] ?? ''; ?></div>
                                    <div class="movie-meta">
                                        <span class="meta-item imdb">IMDb <?php echo $phim['IMDb'] ?? '0.0'; ?></span>
                                        <span class="meta-item">
                                            <i class="fa-solid fa-eye"></i> <?php echo number_format($phim['Soluotxem'] ?? 0); ?> lượt xem
                                        </span>
                                        <span class="meta-item">T16</span>
                                        <span class="meta-item"><?php echo $phim['Namsanxuat'] ?? ''; ?></span>
                                        <span class="meta-item">Phần 1</span>
                                        <span class="meta-item">Tập <?php echo $tapHienTai['Sotapphim'] ?? ''; ?></span>
                                    </div>
                                    <div class="movie-category">
                                        <?php if (!empty($theLoai)): foreach ($theLoai as $item): ?>
                                                <a href="<?php echo _WEB_ROOT; ?>/theloai/<?php echo $item['Matheloai']; ?>" class="genre-item">
                                                    <?php echo $item['Tentheloai']; ?>
                                                </a>
                                        <?php endforeach;
                                        endif; ?>
                                    </div>
                                    <div class="movie-status">
                                        <i class="fa-solid fa-circle-check"></i> Đã cập nhật: Tập <?php echo $tapHienTai['Sotapphim'] ?? ''; ?>
                                    </div>
                                    <div class="movie-description"><?php echo $phim['Gioithieu'] ?? ''; ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="movie-actions-right">
                                <button class="info-action-btn" id="openRatingModal">
                                    <i class="fa-solid fa-star"></i>
                                    <span><?php echo $diemTB; ?>/5</span>
                                    <small><?php echo $soDanhGia; ?> đánh giá</small>
                                </button>
                                <a href="#binhluan" class="info-action-btn">
                                    <i class="fa-solid fa-comment"></i>
                                    <span>Bình luận</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="episode-box">
                    <div class="episode-list">
                        <?php if (!empty($dsTap)): foreach ($dsTap as $tap): ?>
                                <a href="<?php echo _WEB_ROOT; ?>/xem-phim/<?php echo $phim['Maphim']; ?>/<?php echo $tap['Matapphim']; ?>"
                                    class="episode-btn <?php echo ($tap['Matapphim'] == $tapHienTai['Matapphim']) ? 'active' : ''; ?>">
                                    <i class="fa-solid fa-play"></i> Tập <?php echo $tap['Sotapphim']; ?>
                                </a>
                        <?php endforeach;
                        endif; ?>
                    </div>
                </div>

                <div class="comment-box" id="binhluan">
                    <h3 class="comment-title">
                        <i class="fas fa-comments"></i> Bình luận (<span id="comment-count"><?php echo $tongBinhLuan ?? 0; ?></span>)
                    </h3>

                    <?php if (!isset($_SESSION['user_login'])): ?>
                        <div class="comment-login">
                            Vui lòng <a href="<?php echo _WEB_ROOT; ?>/dangnhap">đăng nhập</a> để tham gia bình luận.
                        </div>
                    <?php endif; ?>

                    <textarea placeholder="Viết bình luận..." class="comment-input" id="commentContent" <?php echo !isset($_SESSION['user_login']) ? 'disabled' : ''; ?>></textarea>
                    <div class="comment-action">
                        <button class="comment-btn" id="submitComment" <?php echo !isset($_SESSION['user_login']) ? 'disabled' : ''; ?>>Gửi</button>
                    </div>

                    <div class="comment-list">
                        <?php if (!empty($dsBinhLuan)): ?>
                            <?php foreach ($dsBinhLuan as $bl): ?>
                                <?php if (empty($bl['Mabinhluancha'])): ?>
                                    <div class="comment-item">
                                        <div class="comment-avatar">
                                            <?php if (!empty($bl['Avatar'])): ?>
                                                <img
                                                    src="<?= _WEB_ROOT; ?>/<?= $bl['Avatar']; ?>"
                                                    alt="avatar">
                                            <?php else: ?>
                                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($bl['Tenhienthi']); ?>&background=3b82f6&color=fff" alt="avatar">
                                            <?php endif; ?>
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-header">
                                                <span class="comment-user"><?php echo htmlspecialchars($bl['Tenhienthi']); ?></span>
                                                <span class="comment-time"><?php echo $bl['Ngaytao']; ?></span>
                                            </div>
                                            <div class="comment-text"><?php echo nl2br(htmlspecialchars($bl['Noidung'])); ?></div>

                                            <?php
                                            $soReply = 0;
                                            foreach ($dsBinhLuan as $reply) {
                                                if ($reply['Mabinhluancha'] == $bl['Mabinhluan']) {
                                                    $soReply++;
                                                }
                                            }
                                            ?>

                                            <div class="comment-actions">
                                                <button class="reply-btn" data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                    <i class="fas fa-reply"></i> Trả lời
                                                </button>
                                                <button class="like-btn <?php echo !empty($bl['DaLike']) ? 'liked' : ''; ?>" data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                    <i class="fas fa-thumbs-up"></i>
                                                    <span class="like-count"><?php echo $bl['TongLike'] ?? 0; ?></span>
                                                </button>

                                                <?php if ($soReply > 0): ?>
                                                    <button class="toggle-replies-btn" data-id="<?php echo $bl['Mabinhluan']; ?>">
                                                        <i class="fas fa-chevron-down"></i>
                                                        <span class="toggle-text">Xem <?php echo $soReply; ?> phản hồi</span>
                                                    </button>
                                                <?php endif; ?>

                                                <div class="comment-menu">
                                                    <button class="comment-menu-btn" type="button"><i class="fas fa-ellipsis"></i></button>
                                                    <div class="comment-dropdown">
                                                        <?php if (isset($_SESSION['user_login']) && $_SESSION['user_login']['Manguoidung'] == $bl['Manguoidung']): ?>
                                                            <button class="edit-comment-btn" data-id="<?php echo $bl['Mabinhluan']; ?>"><i class="fas fa-pen"></i> Sửa</button>
                                                            <button class="delete-comment-btn" data-id="<?php echo $bl['Mabinhluan']; ?>"><i class="fas fa-trash"></i> Xóa</button>
                                                        <?php else: ?>
                                                            <button class="report-comment-btn" data-id="<?php echo $bl['Mabinhluan']; ?>"><i class="fas fa-flag"></i> Báo cáo</button>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="comment-children" id="children-<?php echo $bl['Mabinhluan']; ?>" style="display:none;">
                                                <?php foreach ($dsBinhLuan as $reply): ?>
                                                    <?php if ($reply['Mabinhluancha'] == $bl['Mabinhluan']): ?>
                                                        <div class="reply-item">
                                                            <div class="comment-avatar">
                                                                <?php if (!empty($reply['Avatar'])): ?>
                                                                    <img
                                                                        src="<?= _WEB_ROOT; ?>/<?= $reply['Avatar']; ?>"
                                                                        alt="avatar">
                                                                <?php else: ?>
                                                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($reply['Tenhienthi']); ?>&background=6366f1&color=fff" alt="avatar">
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="comment-content">
                                                                <div class="comment-header">
                                                                    <span class="comment-user"><?php echo htmlspecialchars($reply['Tenhienthi']); ?></span>
                                                                    <span class="comment-time"><?php echo $reply['Ngaytao']; ?></span>
                                                                </div>
                                                                <div class="comment-text"><?php echo nl2br(htmlspecialchars($reply['Noidung'])); ?></div>
                                                                <div class="comment-actions">
                                                                    <button class="like-btn <?php echo !empty($reply['DaLike']) ? 'liked' : ''; ?>" data-id="<?php echo $reply['Mabinhluan']; ?>">
                                                                        <i class="fas fa-thumbs-up"></i>
                                                                        <span class="like-count"><?php echo $reply['TongLike'] ?? 0; ?></span>
                                                                    </button>
                                                                    <div class="comment-menu">
                                                                        <button class="comment-menu-btn" type="button"><i class="fas fa-ellipsis"></i></button>
                                                                        <div class="comment-dropdown">
                                                                            <?php if (isset($_SESSION['user_login']) && $_SESSION['user_login']['Manguoidung'] == $reply['Manguoidung']): ?>
                                                                                <button class="edit-comment-btn" data-id="<?php echo $reply['Mabinhluan']; ?>"><i class="fas fa-pen"></i> Sửa</button>
                                                                                <button class="delete-comment-btn" data-id="<?php echo $reply['Mabinhluan']; ?>"><i class="fas fa-trash"></i> Xóa</button>
                                                                            <?php else: ?>
                                                                                <button class="report-comment-btn" data-id="<?php echo $reply['Mabinhluan']; ?>"><i class="fas fa-flag"></i> Báo cáo</button>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="reply-form" id="reply-form-<?php echo $bl['Mabinhluan']; ?>" style="display:none;">
                                                <textarea class="reply-input" placeholder="Nhập phản hồi..."></textarea>
                                                <button class="send-reply-btn" data-parent="<?php echo $bl['Mabinhluan']; ?>">Gửi</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-comment">Chưa có bình luận nào.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="recommend-box">
                    <div class="recommend-header">
                        <h3 class="recommend-title">
                            <i class="fa-solid fa-fire"></i> Phim đề xuất
                        </h3>
                        <a href="<?php echo _WEB_ROOT; ?>/" class="recommend-all">Xem tất cả</a>
                    </div>

                    <?php if (!empty($phimDeXuat)): foreach ($phimDeXuat as $item): ?>
                            <a href="<?php echo _WEB_ROOT; ?>/chitietphim/<?php echo $item['Maphim']; ?>" class="recommend-item">
                                <div class="recommend-thumb">
                                    <img src="<?php echo CloudinaryHelper::getImageUrl($item['poster_public_id']); ?>" alt="poster">
                                    <span class="recommend-quality">HD</span>
                                </div>
                                <div class="recommend-content">
                                    <div class="recommend-name"><?php echo $item['Tenphim']; ?></div>
                                    <div class="recommend-rating">
                                        <i class="fa-solid fa-star"></i> <?php echo $item['IMDb'] ?? '0.0'; ?>
                                    </div>
                                </div>
                            </a>
                    <?php endforeach;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toast"></div>

<div class="report-modal" id="reportCommentModal">
    <div class="report-modal-content">
        <button class="close-report-modal">×</button>
        <h2>Báo cáo bình luận</h2>
        <textarea id="reportCommentContent" placeholder="Nhập lý do báo cáo..."></textarea>
        <button id="submitReportComment">Gửi báo cáo</button>
    </div>
</div>

<script>
    const WEB_ROOT = "<?php echo _WEB_ROOT; ?>";
    const MA_PHIM = "<?php echo $phim['Maphim'] ?? ''; ?>";
    const MA_TAP =
        document.getElementById("tapId").value;
    document.addEventListener('DOMContentLoaded', () => {
        const player = new Plyr('#player');
    });
</script>