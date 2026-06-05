 <?php
    if (!isset($dsPhim)) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
        exit;
    }
    ?>
 <?php
    // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
    $trang_hien_tai = $pagination_info['trang_hien_tai'] ?? 1;;
    $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang'] ?? 5;
    $so_trang = $pagination_info['so_trang'] ?? 1;
    $stt = ($trang_hien_tai - 1) * $so_ban_ghi_moi_trang + 1;
    ?>
 <div class="card shadow-sm border-0 mt-3 mb-4">
     <div class="card-body p-4">
         <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/phim/index"; ?>" method="GET" class="mx-auto">
             <!-- Thanh tìm kiếm chính -->
             <div class="row mb-4">
                 <div class="col-md-10">
                     <div class="input-group">
                         <span class="input-group-text bg-white border-end-0">
                             <i class="fa-solid fa-magnifying-glass text-muted"></i>
                         </span>
                         <input type="text" class="form-control border-start-0 ps-0" name="ten-phim"
                             placeholder="Nhập tên phim hoặc tên khác cần tìm..." id="searchContent">
                     </div>
                 </div>
                 <div class="col-md-2">
                     <button type="submit" class="btn btn-primary w-100">
                         <i class="fa-solid fa-filter me-1"></i> <span class="d-md-none d-lg-inline">Lọc</span>
                     </button>
                 </div>
             </div>
             <div class="row g-3 mb-4">
                 <div class="col-lg-4">
                     <label class="form-label fw-bold small">Mã phim</label>
                     <input type="text" class="form-control" name="ma-phim"
                         placeholder="Nhập mã phim...">
                 </div>
                 <div class="dropdown col-lg-4">
                     <label class="form-label fw-bold small">Quốc gia</label>
                     <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                         -- Chọn quốc gia --
                     </button>
                     <ul class="dropdown-menu">
                         <?php
                            if (isset($dsQuocGia)) {
                                foreach ($dsQuocGia as $quoc_gia) {
                                    echo '<li>
                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                    <input type="checkbox" name="quoc-gia[]" value=' . $quoc_gia['Maquocgia'] . '>' . $quoc_gia['Tenquocgia'] . '
                                    </label>
                                    </li>';
                                }
                            }
                            ?>
                     </ul>
                 </div>
                 <div class="dropdown col-lg-4">
                     <label class="form-label fw-bold small">Thể loại</label>
                     <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                         -- Chọn thể loại --
                     </button>
                     <ul class="dropdown-menu">
                         <?php
                            if (isset($dsTheLoai)) {
                                foreach ($dsTheLoai as $the_loai) {
                                    echo '<li>
                                        <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                            <input type="checkbox" name="the-loai[]" value=' . $the_loai['Matheloai'] . '>' . $the_loai['Tentheloai'] . 
                                        '</label>
                                    </li>';
                                }
                            }
                            ?>
                     </ul>
                 </div>
                 <div class="col-lg-4">
                     <label class="form-label fw-bold small">Dạng phim</label>
                     <select class="form-select" name="dang-phim" id="filterDangPhim">
                         <option value="" selected>-- Tất cả dạng phim --</option>
                         <option value="0">Phim lẻ</option>
                         <option value="1">Phim bộ</option>
                     </select>
                 </div>
                 <div class="col-lg-4">
                     <label class="form-label fw-bold small">Trạng thái</label>
                     <select class="form-select" name="trang-thai" id="filterStatus">
                         <option value="" selected>-- Tất cả trạng thái --</option>
                         <option value="0">Đang tiến hành</option>
                         <option value="1">Đã hoàn thành</option>
                     </select>
                 </div>
                 <div class="col-lg-4">
                     <label class="form-label fw-bold small">Chế độ hiển thị</label>
                     <select class="form-select" name="che-do-hien-thi" id="filterHienThi">
                         <option value="" selected>-- Tất cả chế độ hiển thị --</option>
                         <option value="0">Ẩn</option>
                         <option value="1">Hiển thị</option>
                     </select>
                 </div>
             </div>
             <div class="row mb-4 justify-content-end">
                 <div class="col-12 col-lg-4 col-xl-3">
                     <select class="form-select" name="sort-by" id="filterSort">
                         <option value="">Sắp xếp theo</option>
                         <option value="soluotxem-desc">Số lượt xem giảm dẩn</option>
                         <option value="soluotxem-asc">Số lượt xem tăng dần</option>
                         <option value="namsanxuat-desc">Năm sản xuất mới nhất</option>
                         <option value="namsanxuat-asc">Năm sản xuất cũ nhất</option>
                     </select>
                 </div>
             </div>
             <!-- Nút Reset -->
             <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                 <div id="resultCount" class="mx-auto text-success">
                     <?php
                        $so_phim = $so_phim ?? 0;
                        if (isset($is_filterd)) {
                            if ($is_filterd) {
                                echo "<strong>Đã tìm thấy " . $so_phim . " phim phù hợp với điều kiện lọc!</strong>";
                            }
                        }
                        ?>
                 </div>
                 <button type="reset" class="btn btn-outline-secondary btn-sm" id="btnReset">
                     <i class="fa-solid fa-rotate-left me-1"></i> Hủy bộ lọc
                 </button>
             </div>
         </form>
     </div>
 </div>
 <div class="row mb-4 mx-auto" style="width:95%">
    <div class="col-8 col-sm-6 col-md-4 col-lg-3 col-xl-2 mx-auto mx-lg-0 p-0">
        <a href="<?php echo _WEB_ROOT . "/admin/them-phim"; ?>" class="btn btn-primary w-100">
            <i class="fa-solid fa-circle-plus me-2"></i>Tạo phim mới
        </a>
    </div>
</div>
 <div id="xem-them-cot" class="d-flex justify-content-center gap-3">
     <label>Xem thêm cột: </label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="0">Tên khác</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="1">Số tập</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="2">Thumbnail</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="3">Poster</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="4">Trailer</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="5">Số lượt xem</label>
     <label class="me-3"><input class="me-2 toggle-col" type="checkbox" value="6">Điểm IMDb</label>
 </div>
 
 <div class="table-responsive">
     <table id="table-phim" class="table table-hover mx-auto mt-2 text-center align-middle"
         data-toggle="table"
         data-show-columns="true"
         data-search="true"
         style="width: 95%">
         <thead>
             <tr>
                 <th scope="col">Mã phim</th>
                 <th scope="col">Tên phim</th>
                 <th class="table-phim-col-0 d-none" scope="col">Tên khác</th>
                 <th scope="col">Giới thiệu</th>
                 <th scope="col">Quốc gia</th>
                 <th scope="col">Năm sản xuất</th>
                 <th scope="col">Thời lượng (phút)</th>
                 <th scope="col">Dạng phim</th>
                 <th class="table-phim-col-1 d-none" scope="col">Số tập hiện có/dự kiến</th>
                 <th scope="col">Trạng thái</th>
                 <th scope="col">Hiển thị</th>
                 <th class="table-phim-col-2 d-none" scope="col">Thumbnail</th>
                 <th class="table-phim-col-3 d-none" scope="col">Poster</th>
                 <th class="table-phim-col-4 d-none" scope="col">Trailer</th>
                 <th class="table-phim-col-5 d-none" scope="col">Số lượt xem</th>
                 <th class="table-phim-col-6 d-none" scope="col">Điểm IMDb</th>
                 <th scope="col">Hành động</th>
             </tr>
         </thead>
         <tbody>
             <?php foreach ($dsPhim as $phim) { ?>
                 <tr>
                     <td scope="row" style="width: 100px;"><?php echo $phim['Maphim']; ?></td>
                     <td scope="row" style="max-width: 200px;"><?php echo isset($phim['Tenphim']) ? htmlspecialchars($phim['Tenphim']) : ""; ?></td>
                     <td class="table-phim-col-0 d-none" scope="row" style="max-width: 200px;"><?php echo isset($phim['Tenkhac']) ? htmlspecialchars($phim['Tenkhac']) : ""; ?></td>
                     <td scope="row" class="text-decoration-none link-success fw-bold" role="button" onclick="hienThiGioiThieuPhim(this)"
                         data-ten-phim="<?php echo htmlspecialchars($phim['Tenphim']) ?>" data-gioi-thieu-phim="<?php echo htmlspecialchars($phim['Gioithieu']) ?>">Xem</td>
                     <td scope="row"><?php echo htmlspecialchars($phim['Quocgia']); ?></td>
                     <td scope="row"><?php echo htmlspecialchars($phim['Namsanxuat']); ?></td>
                     <td scope="row"><?php echo htmlspecialchars($phim['Thoiluong']); ?></td>
                     <td scope="row"><?php echo htmlspecialchars($phim['Dangphim']); ?></td>
                     <td class="table-phim-col-1 d-none" scope="row"><?php echo htmlspecialchars($phim['Sotaphienco']) . "/" . htmlspecialchars($phim['Sotapdukien']); ?></td>
                     <?php
                        $bg = "";
                        $trangthai_text = "";
                        if ($phim['Trangthai'] == '1') {
                            $bg = "rgb(75, 192, 104)";
                            $trangthai_text = "Đã hoàn thành";
                        } else {
                            $bg = "rgba(255, 99, 132, 1)";
                            $trangthai_text = "Chưa hoàn thành";
                        }
                        ?>
                     <td scope="row" class="text-center"><span class="badge bg-opacity-10 text-white" style="background-color: <?php echo $bg; ?>">
                             <?php echo $trangthai_text; ?></span>
                     </td>
                     <td scope="row">
                         <?php
                            if (isset($phim['Chedohienthi'])) {
                                if ($phim['Chedohienthi'] == 0) {
                                    echo '<i class="fa-solid fa-eye-slash" title="Đã ẩn"></i>';
                                } else {
                                    echo '<i class="fa-solid fa-eye title="Đang hiện"></i>';
                                }
                            } else {
                                echo "";
                            }
                            ?>
                     </td>
                     <td class="table-phim-col-2 d-none" scope="row"><a class="text-decoration-none link-success fw-bold" href="<?php echo $phim['thumbnail_link']; ?>" target="_blank">Xem</a></td>
                     <td class="table-phim-col-3 d-none" scope="row"><a class="text-decoration-none link-success fw-bold" href="<?php echo $phim['poster_link']; ?>" target="_blank">Xem</a></td>
                     <td class="table-phim-col-4 d-none" scope="row"><a class="text-decoration-none link-success fw-bold" href="<?php echo $phim['trailer_link']; ?>" target="_blank">Xem</a></td>
                     <td class="table-phim-col-5 d-none" scope="row"><?php echo htmlspecialchars($phim['Soluotxem']) ?></td>
                     <td class="table-phim-col-6 d-none" scope="row"><?php echo htmlspecialchars($phim['IMDb']) ?></td>
                     <td scope="row" style="width: 150px;">
                         <div class="dropdown d-flex justify-content-center">
                             <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                 <i class="fa-solid fa-ellipsis-vertical"></i>
                             </button>
                             <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                 <li><a href="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $phim['Maphim']; ?>" class="dropdown-item btn-check-tai-nguyen" ?>Danh sách tập phim</a></li>
                                 <li><a href="<?php echo _WEB_ROOT . "/admin/sua-phim/" . $phim['Maphim']; ?>" class="dropdown-item">Cập nhật</a></li>
                                 <li><button class="dropdown-item btn-delete" data-ma-phim="<?php echo htmlspecialchars($phim['Maphim']); ?>" ?>Xóa</button></li>
                                 <li><button class="dropdown-item btn-check-tai-nguyen" onclick="kiemTraTinhKhaDungTaiNguyen(this)" data-ma-phim="<?php echo htmlspecialchars($phim['Maphim']); ?>" ?>Kiểm tra tài nguyên</button></li>
                             </ul>
                         </div>
                     </td>
                 </tr>
         </tbody>
     <?php $stt++;
                } ?>
     </table>
 </div>
 <?php
    //Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
    $params = $_GET;
    unset($params['page']);
    $query_string = http_build_query($params);
    $search_string = !empty($query_string) ? ("&" . $query_string) : ""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
    ?>
 <div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
     <a href="<?php echo (_WEB_ROOT . "/admin/quan-ly-phim?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
     <!-- chặn tương tác khi ở trang đầu -->
     <?php if ($trang_hien_tai <= 1) { ?>
         <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
     <?php } else { ?>
         <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
     <?php } ?>
     <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
         <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
     <?php } ?>
     <!-- chặn tương tác khi ở trang cuối -->
     <?php if ($trang_hien_tai >= $so_trang) { ?>
         <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
     <?php } else { ?>
         <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
     <?php } ?>
     <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
 </div>
 <!-- Modal giới thiệu phim -->
 <div class="modal fade" id="gioi-thieu-modal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 id="gioiThieuModalTitle" class="modal-title fw-bold">Giới thiệu phim</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body" id="gioiThieuModalContent" style="text-align: justify;">
             </div>
             <div class="modal-footer">
                 <button id="btn-delete-confirm" type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Đóng</button>
             </div>
         </div>
     </div>
 </div>

 <div class="modal fade" id="kiemTraTaiNguyenModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-heart-pulse text-danger me-2"></i>Kiểm Tra Tính Khả Dụng Tài Nguyên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loadingScanner" class="text-center py-4">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <p class="text-muted small">Hệ thống đang tương tác với Cloudinary để quét tài nguyên...</p>
                </div>

                <div id="ketQuaKiemTraTaiNguyenTable" class="table-responsive d-none">
                    <table class="table align-middle table-hover small">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40%;">Tài nguyên</th>
                                <th style="width: 30%;" class="text-center">Trạng thái</th>
                                <th style="width: 30%;" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="danhSachTainguyen">
                            <!-- Kết quả kiểm tra tại đây -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>