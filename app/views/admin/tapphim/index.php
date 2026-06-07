 <?php
    if (!isset($thong_tin_phim)) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
        exit;
    }
    if (!isset($ma_phim)) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
        exit;
    }
    if ($thong_tin_phim === false) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Không tìm thấy phim</p>";
        exit;
    }
    ?>
 <?php
    // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
    $trang_hien_tai = $pagination_info['trang_hien_tai'] ?? 1;;
    $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang'] ?? 5;
    $so_trang = $pagination_info['so_trang'] ?? 1;
    ?>
 <div class="container-fluid py-4">
     <!-- Thông tin phim -->
     <div class="card mb-4 border-0 shadow-sm bg-dark text-white">
         <div class="card-body d-flex align-items-center">
             <img src="<?php echo $thong_tin_phim['Poster']; ?>"
                 alt="Poster" class="rounded me-3" width="100" height="130">
             <div>
                 <span class="badge bg-primary mb-1"><?php echo $thong_tin_phim['Dangphim'] == 0 ? "Phim lẻ" : "Phim bộ"; ?></span>
                 <h3 class="mb-0 fw-bold"><?php echo htmlspecialchars($thong_tin_phim['Tenphim']) ?></h3>
                 <small><?php echo empty($thong_tin_phim['Tenkhac']) == false ? htmlspecialchars($thong_tin_phim['Tenkhac']) : "Không có tên khác" ?></small><br>
                 <small>Mã phim: <?php echo htmlspecialchars($thong_tin_phim['Maphim']); ?> • Tổng số tập hiện có: <span class="text-white fw-bold"><?php echo $thong_tin_phim['Sotaphienco'] ?> tập</span></small>
             </div>
             <a href="<?php echo _WEB_ROOT . "/admin/phim/index" ?>" class="btn btn-outline-light btn-sm ms-auto"><i class="fas fa-arrow-left me-1"></i> Quay lại DS Phim</a>
         </div>
     </div>
     <!-- Khu vực form thêm tập phim mới -->
     <div class="row g-4">
         <div class="col-lg-4">
             <div class="card shadow-sm border-0">
                 <div class="card-header bg-white fw-bold py-3">
                     <i class="fas fa-plus-circle text-success me-1"></i> Thêm tập phim mới
                 </div>
                 <div class="card-body">
                     <form id="form-them-tap-phim" action="" method="POST">
                         <input type="hidden" name="ma-phim" value="<?php echo $ma_phim ?>">
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Số tập phim</label>
                             <input type="text" name="so-tap-phim" class="form-control form-control-sm" placeholder="VD: 1, 2,..." required>
                             <small id="error-so-tap-phim" class="text-danger d-block mt-1"></small>
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Tên tập phim (Không bắt buộc)</label>
                             <input type="text" name="ten-tap-phim" class="form-control form-control-sm" placeholder="VD: Movie#1, Bản Lồng tiếng ...">
                             <small id="error-ten-tap-phim" class="text-danger d-block mt-1"></small>
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Video phim</label>
                             <div class="position-relative">
                                 <div id="zone-tap-phim" class="upload-zone-wrapper ratio-landscape">
                                     <div class="upload-zone" onclick="document.getElementById('input-tap-phim').click()">
                                         <i class="fas fa-video fa-2x text-secondary mb-2"></i>
                                         <p class="mb-1 small fw-bold">Tải lên Video cho tập phim</p>
                                         <p class="text-muted mb-0 small" style="font-size: 11px;">Định dạng hỗ trợ: .mp4, .mov</p>
                                     </div>
                                 </div>

                                 <div id="preview-tap-phim-box" class="media-preview-container ratio-landscape d-none">
                                     <button type="button" class="btn-remove-media" onclick="clearMedia('input-tap-phim', 'preview-tap-phim-box', 'preview-tap-phim-target', 'zone-tap-phim')">
                                         <i class="fas fa-times"></i>
                                     </button>
                                     <div id="preview-tap-phim-target" class="w-100 h-100"></div>
                                 </div>
                             </div>
                             <input type="file" id="input-tap-phim" name="video-tap-phim" accept="video/*" class="d-none">
                             <small id="error-video-tap-phim" class="text-danger d-block mt-1"></small>
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Chế độ hiển thị</label>
                             <select name="che-do-hien-thi" class="form-select form-select-sm">
                                 <option value="1">Hiển thị ngay</option>
                                 <option value="0">Tạm ẩn</option>
                             </select>
                             <small id="error-che-do-hien-thi" class="text-danger d-block mt-1"></small>
                         </div>
                         <button type="submit" id="btn-them-tap-phim" class="btn btn-sm btn-success w-100"><i class="fas fa-save me-1"></i> Lưu tập phim</button>
                     </form>
                 </div>
             </div>
         </div>
         <!-- Khu vực danh sách các tập phim -->
         <div class="col-lg-8">
             <!-- Bộ lọc tập phim -->
             <div class="card shadow-sm border-0 mt-3 mb-4">
                 <div class="card-body p-4">
                     <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim; ?>" method="GET" class="mx-auto">
                         <!-- Thanh tìm kiếm chính -->
                         <div class="row mb-4">
                             <div class="col-md-10">
                                 <div class="input-group">
                                     <span class="input-group-text bg-white border-end-0">
                                         <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                     </span>
                                     <input type="text" class="form-control border-start-0 ps-0" name="so-tap"
                                         placeholder="Nhập số tập cần tìm.." id="searchContent">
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
                                 <label class="form-label fw-bold small">Mã tập phim</label>
                                 <input type="text" class="form-control" name="ma-tap-phim"
                                     placeholder="Nhập mã tập phim...">
                             </div>
                             <div class="col-lg-4">
                                 <label class="form-label fw-bold small">Tên tập phim</label>
                                 <input type="text" class="form-control" name="ten-tap-phim"
                                     placeholder="Nhập tên tập phim...">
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
                         <!-- Nút Reset -->
                         <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                             <div id="resultCount" class="mx-auto text-success">
                                 <?php
                                    $so_tap_phim = $so_tap_phim ?? 0;
                                    if (isset($is_filterd)) {
                                        if ($is_filterd) {
                                            echo "<strong>Đã tìm thấy " . $so_tap_phim . " tập phim phù hợp với điều kiện lọc!</strong>";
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
             <!-- Danh sách tập phim -->
             <div class="card shadow-sm border-0">
                 <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                     <span class="fw-bold text-secondary">Danh sách các tập phim</span>
                 </div>
                 <div class="card-body p-0">
                     <div class="table-responsive">
                         <table class="table table-hover align-middle mb-0 text-center">
                             <thead class="table-light small">
                                 <tr>
                                     <th style="width: 15%;">Tập số</th>
                                     <th style="width: 25%;">Tên tập</th>
                                     <th style="width: 30%;">Cloudinary Public ID</th>
                                     <th style="width: 15%;">Hiển thị</th>
                                     <th style="width: 15%;" class="text-center">Hành động</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 <?php
                                    if (isset($dsTapPhim)) {
                                        foreach ($dsTapPhim as $tap_phim) { ?>
                                         <tr>
                                             <td class="fw-bold text-primary">Tập <?php echo $tap_phim['Sotapphim']; ?></td>
                                             <td><span class="text-secondary small"><?php echo $tap_phim['Tentapphim']; ?></span></td>
                                             <td><a href="<?php echo $tap_phim['VideoLink']; ?>"><code><?php echo $tap_phim['video_public_id']; ?></code> <i class="fa fa-external-link ms-2" aria-hidden="true"></i></a></td>
                                             <td scope="row">
                                                 <?php
                                                    if (isset($tap_phim['Chedohienthi'])) {
                                                        if ($tap_phim['Chedohienthi'] == 0) {
                                                            echo '<i class="fa-solid fa-eye-slash" title="Đã ẩn"></i>';
                                                        } else {
                                                            echo '<i class="fa-solid fa-eye title="Đang hiện"></i>';
                                                        }
                                                    } else {
                                                        echo "";
                                                    }
                                                    ?>
                                             </td>
                                             <td>
                                                 <div class="d-flex justify-content-center gap-1">
                                                     <button class="btn btn-xs btn-sm btn-outline-info btn-preview" onclick="hienThiXemTruocTapPhim(this)"
                                                         data-video-link="<?php echo $tap_phim['VideoLink']; ?>" title="Xem thử"><i class="fas fa-play"></i></button>
                                                     <button data-ma-tap-phim="<?php echo $tap_phim['Matapphim']?>" 
                                                     data-so-tap-phim="<?php echo $tap_phim['Sotapphim']?>" 
                                                     data-ten-tap-phim="<?php echo $tap_phim['Tentapphim']?>" 
                                                     data-video-tap-phim="<?php echo $tap_phim['VideoLink']?>" 
                                                     data-che-do-hien-thi="<?php echo $tap_phim['Chedohienthi']?>"
                                                     class="btn btn-xs btn-sm btn-outline-primary btn-edit" title="Sửa"><i class="fas fa-edit"></i></button>
                                                     <button data-ma-tap-phim="<?php echo $tap_phim['Matapphim'] ?>" class="btn btn-xs btn-sm btn-outline-danger btn-delete" title="Xóa"><i class="fas fa-trash"></i></button>
                                                 </div>
                                             </td>
                                         </tr>
                                 <?php   }
                                    }
                                    ?>


                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
             <!-- Phân trang -->
             <?php
                //Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
                $params = $_GET;
                unset($params['page']);
                $query_string = http_build_query($params);
                $search_string = !empty($query_string) ? ("&" . $query_string) : ""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
                ?>
             <div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                 <a href="<?php echo (_WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim . "?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
                 <!-- chặn tương tác khi ở trang đầu -->
                 <?php if ($trang_hien_tai <= 1) { ?>
                     <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
                 <?php } else { ?>
                     <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim . "?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
                 <?php } ?>
                 <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
                     <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim . "?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
                 <?php } ?>
                 <!-- chặn tương tác khi ở trang cuối -->
                 <?php if ($trang_hien_tai >= $so_trang) { ?>
                     <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
                 <?php } else { ?>
                     <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim . "?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
                 <?php } ?>
                 <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-tap-phim/" . $ma_phim . "?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
             </div>
         </div>
     </div>
 </div>
 <!-- Modal xem trước tập phim -->
 <div class="modal fade" id="preview-tap-modal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 id="gioiThieuModalTitle" class="modal-title fw-bold">Xem trước</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body" id="previewTapModalContent" style="text-align: justify;">
             </div>
             <div class="modal-footer">
                 <button id="btn-delete-confirm" type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Đóng</button>
             </div>
         </div>
     </div>
 </div>
 <!-- Modal sửa tập phim -->
 <div class="modal fade" id="sua-tap-modal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title fw-bold">Sửa tập phim</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body" id="suaTapModalContent" style="text-align: justify;">
                 <div>
                     <div class="card shadow-sm border-0">
                         <div class="card-body">
                             <form id="form-sua-tap-phim" action="" method="POST">
                                 <input type="hidden" name="ma-phim" value="<?php echo $ma_phim ?>">
                                 <div class="mb-3">
                                     <label class="form-label small fw-semibold">Mã tập phim</label>
                                     <input id="input-ma-tap-phim-edit" type="text" name="ma-tap-phim" class="form-control form-control-sm" readonly>
                                     <small id="error-ma-tap-phim-edit" class="text-danger d-block mt-1"></small>
                                 </div>
                                 <div class="mb-3">
                                     <label class="form-label small fw-semibold">Số tập phim</label>
                                     <input id="input-so-tap-phim-edit" type="text" name="so-tap-phim" class="form-control form-control-sm" placeholder="VD: 1, 2,..." required>
                                     <small id="error-so-tap-phim-edit" class="text-danger d-block mt-1"></small>
                                 </div>
                                 <div class="mb-3">
                                     <label class="form-label small fw-semibold">Tên tập phim (Không bắt buộc)</label>
                                     <input id="input-ten-tap-phim-edit" type="text" name="ten-tap-phim" class="form-control form-control-sm" placeholder="VD: Movie#1, Bản Lồng tiếng ...">
                                     <small id="error-ten-tap-phim-edit" class="text-danger d-block mt-1"></small>
                                 </div>
                                 <div class="mb-3">
                                     <label class="form-label small fw-semibold">Video phim</label>
                                     <div class="position-relative">
                                         <div id="zone-tap-phim-edit" class="upload-zone-wrapper ratio-landscape d-none">
                                             <div class="upload-zone" onclick="document.getElementById('input-tap-phim-edit').click()">
                                                 <i class="fas fa-video fa-2x text-secondary mb-2"></i>
                                                 <p class="mb-1 small fw-bold">Tải lên Video cho tập phim</p>
                                                 <p class="text-muted mb-0 small" style="font-size: 11px;">Định dạng hỗ trợ: .mp4, .mov</p>
                                             </div>
                                         </div>

                                         <div id="preview-tap-phim-box-edit" class="media-preview-container ratio-landscape">
                                             <button type="button" class="btn-remove-media" onclick="clearMedia('input-tap-phim-edit', 'preview-tap-phim-box-edit', 'preview-tap-phim-target-edit', 'zone-tap-phim-edit')">
                                                 <i class="fas fa-times"></i>
                                             </button>
                                             <div id="preview-tap-phim-target-edit" class="w-100 h-100">

                                             </div>
                                         </div>
                                     </div>
                                     <input type="file" id="input-tap-phim-edit" name="video-tap-phim" accept="video/*" class="d-none">
                                     <small id="error-video-tap-phim-edit" class="text-danger d-block mt-1"></small>
                                 </div>
                                 <div class="mb-3">
                                     <label class="form-label small fw-semibold">Chế độ hiển thị</label>
                                     <select id="select-che-do-hien-thi-edit" name="che-do-hien-thi" class="form-select form-select-sm">
                                         <option value="1">Hiện</option>
                                         <option value="0">Ẩn</option>
                                     </select>
                                     <small id="error-che-do-hien-thi-edit" class="text-danger d-block mt-1"></small>
                                 </div>
                                 <button type="submit" id="btn-sua-tap-phim" class="btn btn-sm btn-success w-100"><i class="fas fa-save me-1"></i> Lưu tập phim</button>
                             </form>
                         </div>
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button id="btn-delete-confirm" type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Đóng</button>
                 </div>
             </div>
         </div>
     </div>
 </div>