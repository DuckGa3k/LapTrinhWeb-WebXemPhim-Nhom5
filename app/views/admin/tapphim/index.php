 <?php
    if (!isset($thong_tin_phim)) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
        exit;
    }
    if ($thong_tin_phim === false) {
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Không tìm thấy phim</p>";
        exit;
    }
    ?>

 <div class="container-fluid py-4">
     <div class="card mb-4 border-0 shadow-sm bg-dark text-white">
         <div class="card-body d-flex align-items-center">
             <img src="<?php echo $thong_tin_phim['Poster']; ?>"
                 alt="Poster" class="rounded me-3" width="100" height="130">
             <div>
                 <span class="badge bg-primary mb-1"><?php echo $thong_tin_phim['Dangphim'] == 0 ? "Phim lẻ" : "Phim bộ"; ?></span>
                 <h3 class="mb-0 fw-bold"><?php echo htmlspecialchars($thong_tin_phim['Tenphim']) ?></h3>
                 <small><?php echo empty($thong_tin_phim['Tenkhac']) == false ? htmlspecialchars($thong_tin_phim['Tenkhac']) : "Không có" ?></small><br>
                 <small>Mã phim: <?php echo htmlspecialchars($thong_tin_phim['Maphim']); ?> • Tổng số tập hiện có: <span class="text-white fw-bold"><?php echo $thong_tin_phim['Sotaphienco'] ?> tập</span></small>
             </div>
             <a href="<?php echo _WEB_ROOT . "/admin/phim/index" ?>" class="btn btn-outline-light btn-sm ms-auto"><i class="fas fa-arrow-left me-1"></i> Quay lại DS Phim</a>
         </div>
     </div>

     <div class="row g-4">
         <div class="col-lg-4">
             <div class="card shadow-sm border-0">
                 <div class="card-header bg-white fw-bold py-3">
                     <i class="fas fa-plus-circle text-success me-1"></i> Thêm tập phim mới
                 </div>
                 <div class="card-body">
                     <form action="" method="POST">
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Số tập (hoặc tên bản)</label>
                             <input type="text" class="form-control form-control-sm" placeholder="VD: 1, 2, Full, HOÀN..." required>
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Tên tập phim (Không bắt buộc)</label>
                             <input type="text" class="form-control form-control-sm" placeholder="VD: Tập mở đầu, Hậu chiến...">
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Cloudinary Video Public ID</label>
                             <div class="input-group input-group-sm">
                                 <span class="input-group-text bg-light"><i class="fas fa-video"></i></span>
                                 <input type="text" class="form-control" placeholder="VD: movies/lat_mat_7_tap_1" required>
                             </div>
                             <div class="form-text" style="font-size: 0.75rem;">Nhập chính xác ID file đã upload lên Cloudinary.</div>
                         </div>
                         <div class="mb-3">
                             <label class="form-label small fw-semibold">Chế độ hiển thị</label>
                             <select class="form-select form-select-sm">
                                 <option value="1">Hiển thị ngay</option>
                                 <option value="0">Tạm ẩn (Bảo trì/Hẹn giờ)</option>
                             </select>
                         </div>
                         <button type="submit" class="btn btn-sm btn-success w-100"><i class="fas fa-save me-1"></i> Lưu tập phim</button>
                     </form>
                 </div>
             </div>
         </div>

         <div class="col-lg-8">
             <div class="card shadow-sm border-0">
                 <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                     <span class="fw-bold text-secondary">Danh sách các tập phim</span>
                     <div class="d-flex gap-2">
                         <select class="form-select form-select-sm" style="width: 150px;">
                             <option value="">-- Tất cả trạng thái --</option>
                             <option value="1">Đang hiện</option>
                             <option value="0">Đang ẩn</option>
                         </select>
                     </div>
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
                                                     <button class="btn btn-xs btn-sm btn-outline-primary btn-edit" title="Sửa"><i class="fas fa-edit"></i></button>
                                                     <button class="btn btn-xs btn-sm btn-outline-danger btn-delete" title="Xóa"><i class="fas fa-trash"></i></button>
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
         </div>
     </div>
 </div>
  <!-- Modal giới thiệu phim -->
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