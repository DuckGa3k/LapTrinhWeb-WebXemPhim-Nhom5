<div class="container py-5" style="max-width: 600px;">
    <div class="card border-0 shadow-lg p-4" style="background-color: #252525; border: 1px solid rgba(255,255,255,0.1) !important;">
        <a href="<?php echo _WEB_ROOT; ?>" class="text-decoration-none">
            <h3 class="mb-4 text-white fw-bold text-center">Đăng ký thành viên</h3>
        </a>

        <?php if (!empty($thong_bao)): ?>
            <div class="alert alert-info"><?php echo $thong_bao; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label text-white-50 small">Tên hiển thị</label>
                <input name="tenhienthi" type="text" class="form-control bg-dark text-white border-secondary" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white-50 small">Giới tính</label>
                    <select name="gioitinh" class="form-select bg-dark text-white border-secondary" required>
                        <option value="Nam">Nam</option>
                        <option value="Nữ">Nữ</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white-50 small">Ngày sinh</label>
                    <input name="ngaysinh" type="date" class="form-control bg-dark text-white border-secondary" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-white-50 small">Email</label>
                <input name="email" type="email" class="form-control bg-dark text-white border-secondary" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-white-50 small">Số điện thoại</label>
                <input name="sdt" type="text" class="form-control bg-dark text-white border-secondary" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white-50 small">Mật khẩu</label>
                    <input name="matkhau" type="password" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white-50 small">Xác nhận mật khẩu</label>
                    <input name="matkhau_confirm" type="password" class="form-control bg-dark text-white border-secondary" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill mt-3">TẠO TÀI KHOẢN</button>
        </form>

        <div class="mt-4 text-center">
            <a href="<?php echo _WEB_ROOT; ?>/dangnhap" class="text-white-50 text-decoration-none small">Đã có tài khoản? <span class="text-primary">Đăng nhập</span></a>
        </div>
    </div>
</div>
