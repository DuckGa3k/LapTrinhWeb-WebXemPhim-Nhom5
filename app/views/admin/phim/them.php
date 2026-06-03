<div class="container my-5">
    <div class="d-flex align-items-center mb-4">
        <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-phim"; ?>" class="btn btn-outline-secondary me-3"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>

    <form id="form-them-phim" enctype="multipart/form-data" novalidate>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Thông tin chung</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên phim <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="ten-phim" placeholder="Nhập tên phim chính thức">
                        <small id="error-ten-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên khác</label>
                        <input type="text" class="form-control" name="ten-khac" placeholder="Tên tiếng anh, tên gốc...">
                        <small id="error-ten-khac" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Giới thiệu ngắn</label>
                        <textarea class="form-control" name="gioi-thieu" rows="4" placeholder="Tóm tắt nội dung phim..."></textarea>
                        <small id="error-gioi-thieu" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Quốc gia <span class="text-danger">*</span></label>
                        <select class="form-select" name="quoc-gia">
                            <option value="">-- Chọn quốc gia --</option>
                            <option value="VN">Việt Nam</option>
                            <option value="US">Âu Mỹ</option>
                            <option value="KR">Hàn Quốc</option>
                            <option value="JP">Nhật Bản</option>
                            <option value="CN">Trung Quốc</option>
                        </select>
                        <small id="error-quoc-gia" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Năm sản xuất</label>
                        <input type="number" class="form-control" name="nam-san-xuat" min="1900" max="2100" value="2026">
                        <small id="error-nam-san-xuat" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Thời lượng (Phút)</label>
                        <input type="number" class="form-control" name="thoi-luong" min="1" placeholder="Ví dụ: 120">
                        <small id="error-thoi-luong" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold d-block">Thể loại phim <span class="text-danger">*</span></label>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start d-flex justify-content-between align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                -- Chọn thể loại --
                            </button>
                            <ul class="dropdown-menu dropdown-menu-checkbox w-100 p-2">
                                <li>
                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                        <input type="checkbox" class="form-check-input m-0" name="the-loai[]" value="hanh-dong"> Hành động
                                    </label>
                                </li>
                                <li>
                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                        <input type="checkbox" class="form-check-input m-0" name="the-loai[]" value="tinh-cam"> Tình cảm
                                    </label>
                                </li>
                                <li>
                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                        <input type="checkbox" class="form-check-input m-0" name="the-loai[]" value="kinh-di"> Kinh dị
                                    </label>
                                </li>
                                <li>
                                    <label class="dropdown-item d-flex align-items-center gap-2 py-1">
                                        <input type="checkbox" class="form-check-input m-0" name="the-loai[]" value="hai-huoc"> Hài hước
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <small id="error-the-loai" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Dạng phim <span class="text-danger">*</span></label>
                        <select class="form-select" name="dang-phim">
                            <option value="phim-le" selected>Phim lẻ</option>
                            <option value="phim-bo">Phim bộ</option>
                        </select>
                        <small id="error-dang-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Số tập dự kiến</label>
                        <input type="number" class="form-control" name="so-tap-du-kien" min="1" value="1">
                        <small id="error-so-tap-du-kien" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                        <select class="form-select" name="trang-thai">
                            <option value="chua-hoan-thanh" selected>Chưa hoàn thành</option>
                            <option value="da-hoan-thanh">Đã hoàn thành</option>
                        </select>
                        <small id="error-trang-thai" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Chế độ hiển thị <span class="text-danger">*</span></label>
                        <select class="form-select" name="che-do-hien-thi">
                            <option value="an" selected>Ẩn</option>
                            <option value="hien">Hiện</option>
                        </select>
                        <small id="error-che-do-hien-thi" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Điểm IMDb</label>
                        <input type="number" class="form-control" name="diem-imdb" step="0.1" min="0" max="10" placeholder="Ví dụ: 8.5">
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
                            <div id="zone-poster" class="upload-zone-wrapper ratio-poster">
                                <div class="upload-zone" onclick="document.getElementById('input-poster').click()">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-secondary mb-2"></i>
                                    <p class="mb-1 small fw-bold">Tải lên Poster</p>
                                    <p class="text-muted mb-0 small" style="font-size: 11px;">Tỉ lệ chuẩn 2:3 (.jpg, .png)</p>
                                </div>
                            </div>

                            <div id="preview-poster-box" class="media-preview-container ratio-poster d-none">
                                <button type="button" class="btn-remove-media" onclick="clearMedia('input-poster', 'preview-poster-box', 'zone-poster')">
                                    <i class="fas fa-times"></i>
                                </button>
                                <div id="preview-poster-target" class="w-100 h-100"></div>
                            </div>
                        </div>

                        <input type="file" id="input-poster" name="poster-phim" accept="image/*" class="d-none">
                        <small id="error-poster-phim" class="text-danger d-block mt-1"></small>
                    </div>

                    <div class="col-lg-8 d-flex flex-column justify-content-between gap-3">
                        <div>
                            <label class="form-label fw-semibold">Thumbnail phim (Ảnh ngang) <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <div id="zone-thumbnail" class="upload-zone-wrapper ratio-landscape">
                                    <div class="upload-zone" onclick="document.getElementById('input-thumbnail').click()">
                                        <i class="fas fa-image fa-2x text-secondary mb-2"></i>
                                        <p class="mb-1 small fw-bold">Tải lên Thumbnail</p>
                                        <p class="text-muted mb-0 small" style="font-size: 11px;">Tỉ lệ chuẩn 16:9 (.jpg, .png)</p>
                                    </div>
                                </div>

                                <div id="preview-thumbnail-box" class="media-preview-container ratio-landscape d-none">
                                    <button type="button" class="btn-remove-media" onclick="clearMedia('input-thumbnail', 'preview-thumbnail-box', 'zone-thumbnail')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div id="preview-thumbnail-target" class="w-100 h-100"></div>
                                </div>
                            </div>
                            <input type="file" id="input-thumbnail" name="thumbnail-phim" accept="image/*" class="d-none">
                            <small id="error-thumbnail-phim" class="text-danger d-block mt-1"></small>
                        </div>

                        <div>
                            <label class="form-label fw-semibold">Trailer phim</label>
                            <div class="position-relative">
                                <div id="zone-trailer" class="upload-zone-wrapper ratio-landscape">
                                    <div class="upload-zone" onclick="document.getElementById('input-trailer').click()">
                                        <i class="fas fa-video fa-2x text-secondary mb-2"></i>
                                        <p class="mb-1 small fw-bold">Tải lên Video Trailer</p>
                                        <p class="text-muted mb-0 small" style="font-size: 11px;">Định dạng hỗ trợ: .mp4, .mov</p>
                                    </div>
                                </div>

                                <div id="preview-trailer-box" class="media-preview-container ratio-landscape d-none">
                                    <button type="button" class="btn-remove-media" onclick="clearMedia('input-trailer', 'preview-trailer-box', 'zone-trailer')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div id="preview-trailer-target" class="w-100 h-100"></div>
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
            <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Lưu thông tin</button>
        </div>

    </form>
</div>