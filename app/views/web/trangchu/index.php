<?php
// Lấy danh sách phim từ biến $phims được controller truyền qua
$ds = $phims ?? [];
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
?>
<!-- Hero Section -->
<?php if(empty($_SESSION['user_login'])): ?>
<div class="modal fade" id="heroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content border-0" 
             style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
            <div class="modal-body d-flex align-items-center justify-content-center text-center">
                <div class="container text-white">
                    <h1 class="display-2 fw-bold mb-3">MovieHub</h1>
                    <p class="fs-4 mb-5 mx-auto" style="max-width: 700px;">Trải nghiệm hàng ngàn bộ phim bom tấn, phim bộ đặc sắc và anime hấp dẫn với chất lượng cao nhất ngay tại nhà.</p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="<?php echo _WEB_ROOT; ?>/dangky" class="btn btn-primary btn-lg rounded-pill px-5">Tham gia ngay</a>
                        <button type="button" class="btn btn-outline-light btn-lg rounded-pill px-5" data-bs-dismiss="modal">Khám phá</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container my-5" id="kham-pha">
    <div class="recommend-section">
        <h2 class="recommend-title">Phim Mới Cập Nhật</h2>
        
        <div class="recommend-grid">
        <?php if (!empty($ds)): ?>
            <?php foreach ($ds as $phim): ?>
                <!-- Thẻ card phim -->
                <a href="<?php echo _WEB_ROOT;?>/chitietphim/<?php echo $phim['Maphim']; ?>" class="recommend-card">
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

        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center custom-pagination">
                <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>#kham-pha" aria-label="Previous">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>#kham-pha"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>#kham-pha" aria-label="Next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div> <!-- container -->


<style>
    /* Hiệu ứng phóng to poster khi di chuột vào */
    .recommend-card:hover img { transform: scale(1.05); transition: transform 0.3s ease; }
    .recommend-card img { border: 1px solid rgba(255,255,255,0.1); transition: transform 0.3s ease; }
    /* Hiệu ứng đổi màu tên phim */
    .recommend-card:hover .recommend-name { color: #f4d06f; transition: color 0.3s; }

    /* Tùy chỉnh phân trang */
    .custom-pagination .page-link {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        padding: 10px 18px;
        margin: 0 4px;
        border-radius: 10px !important;
        transition: all 0.3s;
    }
    .custom-pagination .page-item.active .page-link {
        background: #f4d06f;
        border-color: #f4d06f;
        color: #000;
        font-weight: bold;
    }
    .custom-pagination .page-link:hover {
        background: rgba(244, 208, 111, 0.2);
        color: #f4d06f;
    }
</style>

<script>
//phân trang
var currentPage = <?php echo $currentPage; ?>;
var totalPages = <?php echo $totalPages; ?>;
var perPage = <?php echo $perPage; ?>;

// Tự động hiển thị Hero Modal khi vào trang (chỉ dành cho khách)
document.addEventListener('DOMContentLoaded', function() {
    var heroModalEl = document.getElementById('heroModal');
    // Chỉ hiển thị nếu chưa nhấn "Khám phá" trong phiên làm việc này
    if (heroModalEl && !sessionStorage.getItem('heroModalDismissed')) {
        var heroModal = new bootstrap.Modal(heroModalEl);
        heroModal.show();

        // Lưu trạng thái vào sessionStorage khi modal bị đóng (nhấn Khám phá)
        heroModalEl.addEventListener('hidden.bs.modal', function () {
            sessionStorage.setItem('heroModalDismissed', 'true');
        });
    }
});
</script>
