<div class="dashboard-content p-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="h4 fw-bold text-dark mb-1">Tổng Quan Hệ Thống Phân Tích</h2>
            <p class="text-muted small mb-0">Theo dõi thời gian thực lưu lượng xem phim, báo lỗi và tài nguyên cloud.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card-modern p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fs-7 fw-semibold tracking-wide d-block mb-1">Kho Phim Hệ Thống</span>
                        <h3 class="fw-bold text-primary mb-0"><?php echo $tong_so_phim ?? 0; ?></h3>
                    </div>
                    <div class="icon-shape bg-primary-subtle text-primary">
                        <i class="fa-solid fa-clapperboard fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card-modern p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fs-7 fw-semibold tracking-wide d-block mb-1">User Mới (Tháng)</span>
                        <h3 class="fw-bold text-success mb-0"><?php echo $so_nguoi_dung_moi ?? 0; ?></h3>
                    </div>
                    <div class="icon-shape bg-success-subtle text-success">
                        <i class="fa-solid fa-user-plus fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card-modern p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fs-7 fw-semibold tracking-wide d-block mb-1">Sự Cố Cần Xử Lý</span>
                        <div class="d-flex align-items-center">
                            <h3 class="fw-bold text-danger mb-0"><?php echo $bao_loi_can_xu_ly ?? 0; ?></h3>
                            <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-bao-loi?trang-thai=0 "; ?>" class="ms-2 text-decoration-none text-danger">Kiểm tra ngay →</a>
                        </div>

                    </div>
                    <div class="icon-shape bg-danger-subtle text-danger">
                        <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card-modern p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fs-7 fw-semibold tracking-wide d-block mb-1">Bình luận cần xem xét</span>
                        <div class="d-flex align-items-center">
                            <h3 class="fw-bold text-warning mb-0"><?php echo $binh_luan_can_xu_ly ?? 0; ?></h3>
                            <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-binh-luan?trang-thai=0 "; ?>" class="ms-2 text-decoration-none text-warning">Kiểm tra ngay →</a>
                        </div>
                    </div>
                    <div class="icon-shape bg-warning-subtle text-warning">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Biểu đồ đường xu hướng lượt xem -->
        <div class="col-lg-12" style="height:300px;">
            <div class="card dashboard-card h-100">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="fa-solid fa-chart-line text-primary me-2"></i>Xu hướng lượt xem</span>

                    <div class="dropdown card-header-dropdown">
                        <button id="btn-change-xu-huong" class="btn btn-sm btn-light border-0 dropdown-toggle px-2.5 py-1 text-secondary font-medium fs-7 rounded-pill"
                            type="button" id="viewsTimeFilter" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-calendar-days me-1 text-muted"></i> Tháng này
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 fs-7" aria-labelledby="viewsTimeFilter">
                            <li class="thoi-gian-xu-huong" data-value="month"><a class="dropdown-item py-2 fw-medium" href="#">Tháng này</a></li>
                            <li class="thoi-gian-xu-huong" data-value="year"><a class="dropdown-item py-2 fw-medium" href="#">Năm này</a></li>
                            <li class="thoi-gian-xu-huong" data-value="all-time"><a class="dropdown-item py-2 fw-medium" href="#">Toàn thời gian</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-wrapper h-100">
                        <canvas id="bieu-do-duong-xu-huong-luot-xem"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Biểu đồ cột ngang top 5 phim xem nhiều nhất -->
        <div class="col-lg-6" style="height:300px;">
            <div class="card dashboard-card h-100">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="fa-solid fa-chart-simple text-info me-2"></i>Top 5 phim xem nhiều nhất</span>

                    <div class="dropdown card-header-dropdown">
                        <button id="btn-change-top-5" class="btn btn-sm btn-light border-0 dropdown-toggle px-2.5 py-1 text-secondary font-medium fs-7 rounded-pill"
                            type="button" id="topMoviesTimeFilter" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-calendar-days me-1 text-muted"></i> Tháng này
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 fs-7" aria-labelledby="topMoviesTimeFilter">
                            <li class="thoi-gian-top-phim" data-value="month"><a class="dropdown-item py-2 fw-medium" href="#">Tháng này</a></li>
                            <li class="thoi-gian-top-phim" data-value="year"><a class="dropdown-item py-2 fw-medium" href="#">Năm này</a></li>
                            <li class="thoi-gian-top-phim" data-value="all-time"><a class="dropdown-item py-2 fw-medium" href="#">Toàn thời gian</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-wrapper h-100">
                        <canvas id="bieu-do-cot-top-5-phim"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Biểu đồ cột ngang top 5 phim còn nhiều báo lỗi chưa xử lý nhất -->
        <div class="col-lg-6" style="height:300px;">
            <div class="card dashboard-card h-100">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="fa-solid fa-chart-simple text-info me-2"></i>Top 5 phim theo số báo lỗi chưa xử lý</span>
                </div>
                <div class="card-body">
                    <div class="chart-wrapper h-100">
                        <canvas id="bieu-do-cot-top-5-phim-theo-bao-loi"></canvas>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>