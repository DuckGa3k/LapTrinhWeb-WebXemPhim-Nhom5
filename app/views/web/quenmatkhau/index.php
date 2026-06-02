<div class="container py-5 my-5" style="max-width: 500px;">
    <div class="card border-0 shadow-lg p-4" style="background-color: #252525; border: 1px solid rgba(255,255,255,0.1) !important;">
        <a href="<?php echo _WEB_ROOT; ?>" class="text-decoration-none">
            <h3 class="mb-3 text-white fw-bold">Khôi phục mật khẩu</h3>
        </a>
        <p class="text-white-50 mb-4 small">Nhập email và mật khẩu mới để khôi phục tài khoản của bạn.</p>

        <?php if (!empty($thong_bao)): ?>
            <div class="alert alert-info"><?php echo $thong_bao; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label text-white-50 small">Email</label>
                <input name="email" type="email" class="form-control bg-dark text-white border-secondary" placeholder="example@gmail.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-white-50 small">Mật khẩu mới</label>
                <input name="matkhau" type="password" class="form-control bg-dark text-white border-secondary" placeholder="********" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-white-50 small">Xác nhận mật khẩu</label>
                <input name="matkhau_confirm" type="password" class="form-control bg-dark text-white border-secondary" placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill">ĐẶT LẠI MẬT KHẨU</button>
        </form>

        <div class="d-flex justify-content-between mt-4">
            <a href="<?php echo _WEB_ROOT; ?>/dangnhap" class="text-white-50 text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Đăng nhập</a>
            <a href="<?php echo _WEB_ROOT; ?>/dangky" class="text-primary text-decoration-none small">Tạo tài khoản</a>
        </div>
    </div>
</div>
