<?php

use Cloudinary\Tag\FormInputTag;
use Monolog\Handler\FallbackGroupHandler;

if (!isset($thong_tin_phim)) {
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
    exit;
}
if ($thong_tin_phim === false) {
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Không tìm thấy phim có mã " . ($ma_phim ?? 0) . "</p>";
    exit;
}
// print_r($cac_the_loai_phim ?? []);
?>
<div class="container my-5">
    <div class="d-flex align-items-center mb-4">
        <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim"; ?>" class="btn btn-outline-secondary me-3"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>

    <form id="form-sua-phim" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="ma-phim" value="<?php echo $thong_tin_phim['Maphim']; ?>">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Thông tin chung</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên phim <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="ten-phim" value="<?php echo $thong_tin_phim['Tenphim']; ?>" placeholder="Nhập tên phim chính thức">
                        <small id="error-ten-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên khác</label>
                        <input type="text" class="form-control" name="ten-khac" value="<?php echo $thong_tin_phim['Tenkhac']; ?>" placeholder="Tên tiếng anh, tên gốc...">
                        <small id="error-ten-khac" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Giới thiệu ngắn</label>
                        <textarea class="form-control" name="gioi-thieu" rows="4" placeholder="Tóm tắt nội dung phim..."><?php echo $thong_tin_phim['Gioithieu']; ?></textarea>
                        <small id="error-gioi-thieu" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Quốc gia <span class="text-danger">*</span></label>
                        <select class="form-select" name="quoc-gia">
                            <option value="">-- Chọn quốc gia --</option>
                            <?php
                            if (isset($dsQuocGia)) {
                                foreach ($dsQuocGia as $quoc_gia) {
                                    if ($quoc_gia['Maquocgia'] == $thong_tin_phim['Maquocgia'])
                                        echo '<option value="' . $quoc_gia['Maquocgia'] . '" selected>' . $quoc_gia['Tenquocgia'] . '</option>';
                                    else
                                        echo '<option value="' . $quoc_gia['Maquocgia'] . '">' . $quoc_gia['Tenquocgia'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <small id="error-quoc-gia" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Năm sản xuất</label>
                        <input type="number" class="form-control" name="nam-san-xuat" min="1900" max="2100" value="<?php echo $thong_tin_phim['Namsanxuat']; ?>">
                        <small id="error-nam-san-xuat" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Thời lượng (Phút)</label>
                        <input type="number" class="form-control" name="thoi-luong" min="1" placeholder="Ví dụ: 120" value="<?php echo $thong_tin_phim['Thoiluong']; ?>">
                        <small id="error-thoi-luong" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold d-block">Thể loại phim <span class="text-danger">*</span></label>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle w-100 d-flex justify-content-between align-items-center text-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                -- Chọn thể loại --
                            </button>
                            <ul class="dropdown-menu dropdown-menu-checkbox w-100 p-2">
                                <?php
                                
                                if (isset($dsTheLoai) && isset($cac_the_loai_phim)) {
                                    foreach ($dsTheLoai as $the_loai) {
                                        $found = false;
                                        foreach ($cac_the_loai_phim as $the_loai_phim) {
                                            if ($the_loai['Matheloai'] == $the_loai_phim['Matheloai']) {
                                                echo '<li>
                                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                                        <input type="checkbox" checked class="form-check-input m-0" name="the-loai[]" value="' . $the_loai['Matheloai'] . '">' . $the_loai['Tentheloai'] . '
                                                    </label>
                                                </li>';
                                                $found = true;
                                                break;
                                            }
                                        }
                                        if(!$found){
                                            echo '<li>
                                                <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                                    <input type="checkbox" class="form-check-input m-0" name="the-loai[]" value="' . $the_loai['Matheloai'] . '">' . $the_loai['Tentheloai'] . '
                                                </label>
                                            </li>';
                                        }
                                        
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                        <small id="error-the-loai" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Dạng phim <span class="text-danger">*</span></label>
                        <select class="form-select" name="dang-phim">
                            <?php
                            $dang_phim_hop_le = [0 => "Phim lẻ", 1 => "Phim bộ"];
                            foreach ($dang_phim_hop_le as $key => $dang_phim) {
                                if ($key == $thong_tin_phim['Dangphim']) {
                                    echo '<option value="' . $key . '" selected>' . $dang_phim . '</option>';
                                } else {
                                    echo '<option value="' . $key . '">' . $dang_phim . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <small id="error-dang-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Số tập dự kiến</label>
                        <input type="number" class="form-control" name="so-tap-du-kien" min="1" value="<?php echo $thong_tin_phim['Sotapdukien']; ?>">
                        <small id="error-so-tap-du-kien" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                        <select class="form-select" name="trang-thai">
                            <?php
                            $trang_thai_hop_le = [0 => "Chưa hoàn thành", 1 => "Đã hoàn thành"];
                            foreach ($trang_thai_hop_le as $key => $trang_thai) {
                                if ($key == $thong_tin_phim['Trangthai']) {
                                    echo '<option value="' . $key . '" selected>' . $trang_thai . '</option>';
                                } else {
                                    echo '<option value="' . $key . '">' . $trang_thai . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <small id="error-trang-thai" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Chế độ hiển thị <span class="text-danger">*</span></label>
                        <select class="form-select" name="che-do-hien-thi">
                            <?php
                            $hien_thi_hop_le = [0 => "Ẩn", 1 => "Hiện"];
                            foreach ($hien_thi_hop_le as $key => $hien_thi) {
                                if ($key == $thong_tin_phim['Trangthai']) {
                                    echo '<option value="' . $key . '" selected>' . $hien_thi . '</option>';
                                } else {
                                    echo '<option value="' . $key . '">' . $hien_thi . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <small id="error-che-do-hien-thi" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Điểm IMDb</label>
                        <input type="number" class="form-control" name="diem-imdb" step="0.1" min="1" max="10" placeholder="Ví dụ: 8.5" value="<?php echo $thong_tin_phim['IMDb']; ?>">
                        <small id="error-diem-imdb" class="text-danger d-block mt-1"></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold text-primary">
                    <i class="fas fa-photo-video me-2"></i>Hình ảnh & Media phim
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">

                    <div class="col-lg-4 d-flex flex-column">
                        <label class="form-label fw-semibold">Poster phim (Ảnh đứng) <span class="text-danger">*</span></label>

                        <div class="flex-grow-1">
                            <div id="zone-poster" class="upload-zone-wrapper ratio-poster d-none">
                                <div class="upload-zone" onclick="document.getElementById('input-poster').click()">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-secondary mb-2"></i>
                                    <p class="mb-1 small fw-bold">Tải lên Poster</p>
                                    <p class="text-muted mb-0 small" style="font-size: 11px;">Tỉ lệ chuẩn 2:3 (.jpg, .png)</p>
                                </div>
                            </div>

                            <div id="preview-poster-box" class="media-preview-container ratio-poster">
                                <button type="button" class="btn-remove-media" onclick="clearMedia('input-poster', 'preview-poster-box', 'zone-poster')">
                                    <i class="fas fa-times"></i>
                                </button>
                                <div id="preview-poster-target" class="w-100 h-100">
                                    <img src="<?php echo CloudinaryHelper::getImageUrl($thong_tin_phim['poster_public_id']); ?>" alt="Preview">
                                </div>
                            </div>
                        </div>

                        <input type="file" id="input-poster" name="poster-phim" accept="image/*" class="d-none">
                        <small id="error-poster-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-lg-8 d-flex flex-column justify-content-between gap-3">
                        <div>
                            <label class="form-label fw-semibold">Thumbnail phim (Ảnh ngang) <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <div id="zone-thumbnail" class="upload-zone-wrapper ratio-landscape d-none">
                                    <div class="upload-zone" onclick="document.getElementById('input-thumbnail').click()">
                                        <i class="fas fa-image fa-2x text-secondary mb-2"></i>
                                        <p class="mb-1 small fw-bold">Tải lên Thumbnail</p>
                                        <p class="text-muted mb-0 small" style="font-size: 11px;">Tỉ lệ chuẩn 16:9 (.jpg, .png)</p>
                                    </div>
                                </div>

                                <div id="preview-thumbnail-box" class="media-preview-container ratio-landscape">
                                    <button type="button" class="btn-remove-media" onclick="clearMedia('input-thumbnail', 'preview-thumbnail-box', 'zone-thumbnail')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div id="preview-thumbnail-target" class="w-100 h-100">
                                        <img src="<?php echo CloudinaryHelper::getImageUrl($thong_tin_phim['thumbnail_public_id']); ?>" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            <input type="file" id="input-thumbnail" name="thumbnail-phim" accept="image/*" class="d-none">
                            <small id="error-thumbnail-phim" class="text-danger d-block mt-1"></small>
                        </div>

                        <div>
                            <label class="form-label fw-semibold">Trailer phim</label>
                            <div class="position-relative">
                                <div id="zone-trailer" class="upload-zone-wrapper ratio-landscape <?php if(!empty($thong_tin_phim['trailer_public_id'])) echo "d-none"; ?>">
                                    <div class="upload-zone" onclick="document.getElementById('input-trailer').click()">
                                        <i class="fas fa-video fa-2x text-secondary mb-2"></i>
                                        <p class="mb-1 small fw-bold">Tải lên Video Trailer</p>
                                        <p class="text-muted mb-0 small" style="font-size: 11px;">Định dạng hỗ trợ: .mp4, .mov</p>
                                    </div>
                                </div>

                                <div id="preview-trailer-box" class="media-preview-container ratio-landscape <?php if(empty($thong_tin_phim['trailer_public_id'])) echo "d-none"; ?>">
                                    <button type="button" class="btn-remove-media" onclick="clearMedia('input-trailer', 'preview-trailer-box', 'zone-trailer')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div id="preview-trailer-target" class="w-100 h-100">
                                        <?php 
                                        if(!empty($thong_tin_phim['trailer_public_id'])) 
                                            echo '<video controls class="w-100 h-100">
                                                <source src="'. CloudinaryHelper::getVideoUrl($thong_tin_phim['trailer_public_id']) .'" type="video/mp4">
                                            </video>'; ?>
                                    </div>
                                </div>
                            </div>
                            <input type="file" id="input-trailer" name="trailer-phim" accept="video/*" class="d-none">
                            <small id="error-trailer-phim" class="text-danger d-block mt-1"></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-5">
            <button type="button" class="btn btn-light border px-4">Hủy bỏ</button>
            <button id="btn-save" type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Lưu thông tin</button>
        </div>

    </form>
</div>