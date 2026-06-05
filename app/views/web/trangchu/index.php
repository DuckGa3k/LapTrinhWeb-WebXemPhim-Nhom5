<?php
// Lấy danh sách phim từ biến $phims được controller truyền qua
$ds = $phims ?? [];
$deCu = $phimDeCu ?? []; // Sử dụng dữ liệu phim đề cử
$topTuan = $topPhims ?? []; // Sử dụng dữ liệu top phim
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
?>
<?php require_once _DIR_ROOT . "/app/views/web/blocks/header.php"; ?>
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
                        <a href="<?php echo _WEB_ROOT; ?>/dangnhap" class="btn btn-primary btn-lg rounded-pill px-5">Tham gia ngay</a>
                        <button type="button" class="btn btn-outline-light btn-lg rounded-pill px-5" data-bs-dismiss="modal">Khám phá</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container my-5" id="kham-pha">
    <div class="row">
        <!-- Cột Trái: Danh sách phim chính -->
        <div class="col-lg-9">
            <!-- Phần Phim Đề Cử Nổi Bật -->
            <?php if (!empty($deCu)): ?>
            <div class="featured-section mb-5 p-4 rounded-4" style="background: linear-gradient(135deg, rgba(255,193,7,0.05) 0%, rgba(0,0,0,0) 100%); border: 1px solid rgba(255,193,7,0.1);">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="recommend-title mb-0 fs-3"><i class="fas fa-fire text-danger me-2 anim-pulse"></i>Phim Đề Cử</h2>
                    <div class="slider-nav d-none d-md-flex gap-2">
                        <button class="nav-btn" onclick="scrollSlider(-1)"><i class="fas fa-chevron-left"></i></button>
                        <button class="nav-btn" onclick="scrollSlider(1)"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="featured-slider pb-3" id="featuredSlider">
                    <?php foreach ($deCu as $pdc): ?>
                        <a href="<?php echo _WEB_ROOT;?>/chitietphim/<?php echo $pdc['Maphim']; ?>" class="recommend-card featured-card">
                            <div class="poster-wrapper">
                                <img src="<?php echo $pdc['poster_url']; ?>" alt="<?php echo htmlspecialchars($pdc['Tenphim']); ?>">
                                <div class="featured-badge"><i class="fas fa-bolt me-1"></i>HOT</div>
                                <div class="card-year"><?php echo $pdc['Namsanxuat']; ?></div>
                                <div class="featured-overlay">
                                    <div class="play-icon"><i class="fas fa-play"></i></div>
                                </div>
                            </div>
                            <div class="recommend-name"><?php echo htmlspecialchars($pdc['Tenphim']); ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="recommend-section">
                <h2 class="recommend-title"><i class="fas fa-sync-alt text-primary me-2"></i>Phim Mới Cập Nhật</h2>
                <div class="recommend-grid">
                    <?php if (!empty($ds)): ?>
                        <?php foreach ($ds as $phim): ?>
                            <a href="<?php echo _WEB_ROOT;?>/chitietphim/<?php echo $phim['Maphim']; ?>" class="recommend-card">
                                <div class="poster-wrapper">
                                    <img src="<?php echo $phim['poster_url']; ?>" alt="<?php echo htmlspecialchars($phim['Tenphim']); ?>" loading="lazy">
                                    <div class="card-year"><?php echo $phim['Namsanxuat']; ?></div>
                                </div>
                                <div class="recommend-name"><?php echo htmlspecialchars($phim['Tenphim']); ?></div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="w-100"><p class="text-white-50 text-center py-5 italic">Đang cập nhật...</p></div>
                    <?php endif; ?>
                </div>

                <!-- Phân trang -->
                <?php if ($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center custom-pagination">
                        <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>#kham-pha"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>#kham-pha"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>#kham-pha"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
        <!-- Cột Phải: Bảng xếp hạng -->
        <div class="col-lg-3 mt-5 mt-lg-0">
            <!-- BXH Xem Nhiều -->
            <div class="ranking-sidebar p-4 rounded-4" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(10px);">
                <h3 class="recommend-title fs-4 mb-4 text-warning"><i class="fas fa-crown me-2"></i>BXH Xem Nhiều</h3>
                <div class="ranking-list">
                    <?php if(!empty($topTuan)): ?>
                        <?php foreach($topTuan as $index => $tp): ?>
                        <a href="<?php echo _WEB_ROOT;?>/chitietphim/<?php echo $tp['Maphim']; ?>" class="ranking-item d-flex align-items-center mb-3 text-decoration-none group">
                            <div class="rank-num me-3 <?php echo $index < 3 ? 'top-rank' : ''; ?>">
                                <?php echo $index + 1; ?>
                            </div>
                            <div class="rank-thumb me-3">
                                <img src="<?php echo $tp['poster_url']; ?>" alt="" style="width: 50px; height: 70px; object-fit: cover; border-radius: 8px;">
                            </div>
                            <div class="rank-info overflow-hidden">
                                <div class="text-white fw-semibold text-truncate mb-1" style="font-size: 14px;"><?php echo htmlspecialchars($tp['Tenphim']); ?></div>
                                <div class="text-secondary small d-flex align-items-center">
                                    <i class="fas fa-eye me-1 text-warning" style="font-size: 10px;"></i>
                                    <?php echo number_format($tp['Soluotxem']); ?>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- BXH Điểm Cao (IMDb) - Nằm ngay dưới -->
            <div class="ranking-sidebar p-4 rounded-4 mt-5" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(10px);">
                <h3 class="recommend-title fs-4 mb-4 text-info"><i class="fas fa-star me-2"></i>BXH Điểm Cao</h3>
                <div class="ranking-list">
                    <?php if(!empty($topDiem)): ?>
                        <?php foreach($topDiem as $index => $tp): ?>
                        <a href="<?php echo _WEB_ROOT;?>/chitietphim/<?php echo $tp['Maphim']; ?>" class="ranking-item d-flex align-items-center mb-3 text-decoration-none group">
                            <div class="rank-num me-3 <?php echo $index < 3 ? 'top-rank' : ''; ?>">
                                <?php echo $index + 1; ?>
                            </div>
                            <div class="rank-thumb me-3">
                                <img src="<?php echo $tp['poster_url']; ?>" alt="" style="width: 50px; height: 70px; object-fit: cover; border-radius: 8px;">
                            </div>
                            <div class="rank-info overflow-hidden">
                                <div class="text-white fw-semibold text-truncate mb-1"><?php echo htmlspecialchars($tp['Tenphim']); ?></div>
                                <div class="text-secondary small d-flex align-items-center">
                                    <i class="fas fa-star me-1 text-info" style="font-size: 10px;"></i>
                                    <?php echo number_format($tp['IMDb'], 1); ?>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
<style>
    /* Layout & Grid */
    .recommend-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 18px;
        justify-content: center;
    }

    /* Card Styles */
    .recommend-card {
        display: block;
        max-width: 220px;
        width: 100%;
    }
    .featured-slider {
        display: flex;
        flex-wrap: nowrap;
        gap: 16px;
        overflow-x: auto;
        padding-bottom: 4px;
        scroll-snap-type: none; /* Tắt snap để trôi mượt mà không bị giật */
        -webkit-overflow-scrolling: touch;
    }
    .featured-slider::-webkit-scrollbar {
        height: 8px;
    }
    .featured-slider::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.18);
        border-radius: 999px;
    }
    .featured-slider::-webkit-scrollbar-track {
        background: transparent;
    }
    .featured-card {
        flex: 0 0 180px;
        max-width: 180px;
        scroll-snap-align: start;
        text-decoration: none;
    }
    .featured-card .poster-wrapper {
        margin-bottom: 10px;
    }
    .recommend-card .poster-wrapper { position: relative; overflow: hidden; border-radius: 16px; margin-bottom: 12px; }
    .card-badge { position: absolute; top: 10px; left: 10px; background: #ffc107; color: #000; font-weight: 800; font-size: 10px; padding: 2px 8px; border-radius: 4px; z-index: 2; }
    .card-year { position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 4px; backdrop-filter: blur(4px); }
    
    .featured-badge { 
        position: absolute; 
        top: 8px; 
        left: 8px; 
        background: #ff4757; 
        color: #fff; 
        font-weight: 800; 
        font-size: 12px; 
        padding: 5px 10px; 
        border-radius: 4px; 
        z-index: 10; 
        display: flex; 
        align-items: center; 
        gap: 5px;
        backdrop-filter: blur(4px);
    }
    
    .featured-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 5;
        border-radius: 16px;
    }
    
    .featured-card:hover .featured-overlay {
        opacity: 1;
    }
    
    .play-icon {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff4757;
        font-size: 24px;
        transition: all 0.3s ease;
    }
    
    .featured-card:hover .play-icon {
        transform: scale(1.1);
        background: #fff;
    }
    
    .featured-card .card-year {
        position: absolute;
        bottom: 8px;
        right: 8px;
        background: rgba(0,0,0,0.75);
        color: #fff;
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 4px;
        backdrop-filter: blur(4px);
        z-index: 10;
        font-weight: 600;
    }
    
    .slider-nav .nav-btn {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.12);
        background: rgba(255,255,255,0.08);
        color: #fff;
        transition: transform 0.2s ease, background 0.2s ease;
    }
    .slider-nav .nav-btn:hover {
        transform: scale(1.05);
        background: rgba(255,255,255,0.15);
    }

    /* Hiệu ứng phóng to poster khi di chuột vào */
    .recommend-card:hover img { transform: scale(1.08); }
    .recommend-card img { width: 100%; aspect-ratio: 2/3; object-fit: cover; transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(255,255,255,0.1); }
    
    /* Hiệu ứng đổi màu tên phim */
    .recommend-name { font-size: 15px; font-weight: 600; color: #e5e7eb; transition: color 0.3s; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .recommend-card:hover .recommend-name { color: #ffc107; }

    /* Ranking Styles */
    .ranking-item { transition: all 0.3s ease; }
    .ranking-item:hover { transform: translateX(8px); }
    .rank-num { font-size: 24px; font-weight: 800; color: rgba(255,255,255,0.2); min-width: 30px; font-style: italic; }
    .rank-num.top-rank { color: #ffc107; text-shadow: 0 0 10px rgba(255, 193, 7, 0.3); }

    /*hover poster*/
    .poster-wrapper { position: relative; }
    .overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.6);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .poster-wrapper:hover .overlay { opacity: 1; }
    .overlay-content { color: #fff; text-align: center; }
    .overlay-content h5 { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
    .overlay-content .badge { font-size: 12px; }
    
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
    //Nếu vừa đăng xuất
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('logged_out') === 'true') {
        //Xóa trạng thái đã đóng modal trong sessionStorage để lần sau vào lại sẽ hiển thị modal
        sessionStorage.removeItem('heroModalDismissed');
    }
    //Hiển thị modal khi reset trang 
    var heroModalEl = document.getElementById('heroModal');
    const urlParams2 = new URLSearchParams(window.location.search);
    if (urlParams2.get('page') === null) {
            sessionStorage.removeItem('heroModalDismissed');
        }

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
function setauto() {
    var auto = document.getElementById("auto");
    if (auto.checked) {
        auto.value = "1";
    } else {
        auto.value = "0";
    }
}

// Logic cho Slider Phim Đề Cử
const slider = document.getElementById('featuredSlider');
if (slider) {
    // 1. Tạo vòng lặp vô tận bằng cách nhân đôi các card phim bên trong HTML
    const originalContent = slider.innerHTML;
    slider.innerHTML = originalContent + originalContent;

    let isPaused = false;
    let scrollSpeed = 0.8; // Tốc độ trôi (pixel mỗi frame), có thể chỉnh tùy ý
    
    // 2. Sử dụng requestAnimationFrame để tạo hiệu ứng trôi cực kỳ mượt mà
    function autoPlay() {
        if (!isPaused) {
            slider.scrollLeft += scrollSpeed;
            
            // Nếu đã trôi hết một nửa (tương đương hết danh sách gốc), nhảy về 0 ngay lập tức
            // Vì danh sách đã được nhân đôi nên người dùng không thấy sự khác biệt
            if (slider.scrollLeft >= slider.scrollWidth / 2) {
                slider.scrollLeft = 0;
            }
        }
        requestAnimationFrame(autoPlay);
    }
    
    // Bắt đầu chạy ngay khi tải trang
    requestAnimationFrame(autoPlay);

    // Tạm dừng khi di chuột vào vùng đề cử
    const featuredSection = document.querySelector('.featured-section');
    if (featuredSection) {
        featuredSection.addEventListener('mouseenter', () => {
            isPaused = true;
            slider.style.scrollBehavior = 'smooth'; // Cho phép cuộn mượt khi dùng nút
        });
        featuredSection.addEventListener('mouseleave', () => {
            isPaused = false;
            slider.style.scrollBehavior = 'auto'; // Tắt mượt để autoPlay không bị khựng
        });
    }
}

// Hàm cuộn bằng nút điều hướng
function scrollSlider(direction) {
    const slider = document.getElementById('featuredSlider');
    if (slider) {
        const scrollAmount = 360; 
        slider.scrollBy({
            left: direction * scrollAmount,
            behavior: 'smooth'
        });
    }
}
</script>
