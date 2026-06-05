<?php require_once _DIR_ROOT . "/app/views/web/blocks/header.php"; ?>
<link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/css/web/timkiem.css">

<div class="search-page-wrapper">
<div class="container">
    <h2 class="mb-4 text-warning">🔎 Tìm kiếm nâng cao</h2>

    <form method="GET" action="" class="filter-section" shadow-ig>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="filter-label">Tên phim / Tên khác</label>
                <input type="text" name="q" class="form-control custom-select-search" value="<?= htmlspecialchars($filters['ten_phim']) ?>" placeholder="Nhập tên phim...">
            </div>

            <div class="col-md-4">
                <label class="filter-label">Dạng phim</label>
                <select name="type" class="form-select custom-select-search">
                    <option value="">-- Tất cả --</option>
                    <option value="0" <?= $filters['dang_phim'] === '0' ? 'selected' : '' ?>>Phim lẻ</option>
                    <option value="1" <?= $filters['dang_phim'] === '1' ? 'selected' : '' ?>>Phim bộ</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="filter-label">Trạng thái phát hành</label>
                <select name="status" class="form-select custom-select-search">
                    <option value="">-- Tất cả --</option>
                    <option value="0" <?= $filters['trang_thai'] === '0' ? 'selected' : '' ?>>Đang tiến hành</option>
                    <option value="1" <?= $filters['trang_thai'] === '1' ? 'selected' : '' ?>>Đã hoàn thành</option>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label class="filter-label">Thể loại (Chọn nhiều)</label>
                <div class="checkbox-container">
                    <?php foreach ($listTheLoai as $tl): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="genres[]" value="<?= $tl['Matheloai'] ?>" id="tl_<?= $tl['Matheloai'] ?>" <?= in_array($tl['Matheloai'], $filters['the_loai']) ? 'checked' : '' ?>>
                            <label class="form-check-label text-white-50" for="tl_<?= $tl['Matheloai'] ?>"><?= htmlspecialchars($tl['Tentheloai']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="filter-label">Quốc gia (Chọn nhiều)</label>
                <div class="checkbox-container">
                    <?php foreach ($listQuocGia as $qg): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="countries[]" value="<?= $qg['Maquocgia'] ?>" id="qg_<?= $qg['Maquocgia'] ?>" <?= in_array($qg['Maquocgia'], $filters['quoc_gia']) ? 'checked' : '' ?>>
                            <label class="form-check-label text-white-50" for="qg_<?= $qg['Maquocgia'] ?>"><?= htmlspecialchars($qg['Tenquocgia']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="filter-label">Năm sản xuất (Chọn nhiều)</label>
                <div class="checkbox-container">
                    <?php foreach ($listNam as $nam): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="years[]" value="<?= $nam ?>" id="yr_<?= $nam ?>" <?= in_array($nam, $filters['nam_san_xuat']) ? 'checked' : '' ?>>
                            <label class="form-check-label text-white-50" for="yr_<?= $nam ?>"><?= $nam ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-submit-search px-4 fw-bold">Tìm kiếm phim</button>
            <a href="?" class="btn btn-outline-secondary text-white ms-2">Xóa bộ lọc</a>
        </div>
    </form>

    <div class="result-info-bar">
        <div class="result-count">Kết quả tìm kiếm: <span><?= $totalMovies ?></span> bộ phim</div>
    </div>

    <div class="recommend-grid mt-4">
        <?php if (!empty($movies)): ?>
            <?php foreach ($movies as $movie): ?>
                <a href="<?= _WEB_ROOT ?>/chitietphim/<?= $movie['Maphim'] ?>" class="recommend-card">
                    <div class="poster-wrapper">
                        <img src="<?= CloudinaryHelper::getImageUrl($movie['poster_public_id']) ?>" alt="<?= htmlspecialchars($movie['Tenphim']) ?>" loading="lazy">
                        <div class="overlay">
                            <div class="overlay-content">
                                <h5><?= htmlspecialchars($movie['Tenphim']) ?></h5>
                                <p><?= htmlspecialchars($movie['Tentheloai'] ?? '') ?></p>
                                <span class="badge bg-secondary"><?= $movie['Namsanxuat'] ?></span>
                            </div>
                        </div>
                        <div class="card-year"><?= $movie['Namsanxuat'] ?></div>
                    </div>
                    <div class="recommend-name"><?= htmlspecialchars($movie['Tenphim']) ?></div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">
                <p class="fs-5 text-muted">Không tìm thấy bộ phim nào khớp với tiêu chuẩn tìm kiếm nâng cao của bạn.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center custom-pagination">
                <?php $queryString = $_GET; ?>
                
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <?php $queryString['page'] = $currentPage - 1; ?>
                    <a class="page-link" href="?<?= http_build_query($queryString) ?>">Trước</a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                        <?php $queryString['page'] = $i; ?>
                        <a class="page-link" href="?<?= http_build_query($queryString) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <?php $queryString['page'] = $currentPage + 1; ?>
                    <a class="page-link" href="?<?= http_build_query($queryString) ?>">Sau</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>
</div>
