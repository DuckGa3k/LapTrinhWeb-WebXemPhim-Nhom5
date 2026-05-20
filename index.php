<?php
/** @var array $filters */
/** @var array $listTheLoai */
/** @var array $listQuocGia */
/** @var array $listNam */
/** @var array $movies */
/** @var int $totalMovies */
/** @var int $totalPages */
/** @var int $currentPage */
?>
...<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm Kiếm Nâng Cao - Dự Án Xem Phim</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #141414; color: #fff; }
        .filter-section { background: #2f2f2f; padding: 25px; border-radius: 8px; margin-bottom: 30px; }
        .form-label { font-weight: 600; color: #ccc; }
        .checkbox-container { max-height: 130px; overflow-y: auto; border: 1px solid #444; padding: 10px; border-radius: 4px; background: #222; }
        .movie-card { background: #222; border: 1px solid #333; border-radius: 6px; overflow: hidden; margin-bottom: 25px; transition: 0.3s; }
        .movie-card:hover { transform: scale(1.03); }
        .movie-card img { width: 100%; height: 300px; object-fit: cover; }
        .movie-title { padding: 12px; font-weight: bold; font-size: 15px; text-align: center; color: #fff; text-overflow: ellipsis; white-space: nowrap; overflow: hidden; }
        .page-link { background-color: #222; border-color: #333; color: #fff; }
        .page-item.active .page-link { background-color: #dc3545; border-color: #dc3545; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-warning">🔎 Tìm kiếm nâng cao</h2>

    <form method="GET" action="" class="filter-section">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tên phim / Tên khác</label>
                <input type="text" name="q" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($filters['ten_phim']) ?>" placeholder="Nhập tên phim...">
            </div>

            <div class="col-md-4">
                <label class="form-label">Dạng phim</label>
                <select name="type" class="form-select bg-dark text-white border-secondary">
                    <option value="">-- Tất cả --</option>
                    <option value="0" <?= $filters['dang_phim'] === '0' ? 'selected' : '' ?>>Phim lẻ</option>
                    <option value="1" <?= $filters['dang_phim'] === '1' ? 'selected' : '' ?>>Phim bộ</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Trạng thái phát hành</label>
                <select name="status" class="form-select bg-dark text-white border-secondary">
                    <option value="">-- Tất cả --</option>
                    <option value="0" <?= $filters['trang_thai'] === '0' ? 'selected' : '' ?>>Đang tiến hành</option>
                    <option value="1" <?= $filters['trang_thai'] === '1' ? 'selected' : '' ?>>Đã hoàn thành</option>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label class="form-label">Thể loại (Chọn nhiều)</label>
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
                <label class="form-label">Quốc gia (Chọn nhiều)</label>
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
                <label class="form-label">Năm sản xuất (Chọn nhiều)</label>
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
            <button type="submit" class="btn btn-danger px-4 fw-bold">Tìm kiếm phim</button>
            <a href="?" class="btn btn-outline-secondary text-white ms-2">Xóa bộ lọc</a>
        </div>
    </form>

    <h3 class="mb-4 text-white-50">Kết quả tìm kiếm (<?= $totalMovies ?> kết quả)</h3>
    <div class="row">
        <?php if (!empty($movies)): ?>
            <?php foreach ($movies as $movie): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="movie-card">
                        <img src="<?= CloudinaryHelper::getImageUrl($movie['poster_public_id']) ?>" alt="<?= htmlspecialchars($movie['Tenphim']) ?>">
                        <div class="movie-title" title="<?= htmlspecialchars($movie['Tenphim']) ?>">
                            <?= htmlspecialchars($movie['Tenphim']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">
                <p class="fs-5 text-muted">Không tìm thấy bộ phim nào khớp với tiêu chuẩn tìm kiếm nâng cao của bạn.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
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
</body>
</html>