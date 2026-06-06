<div class="container py-5 my-5" style="max-width: 480px;">
    <div class="card border-0 shadow-lg p-4" style="background-color: #252525; border: 1px solid rgba(255,255,255,0.1) !important;">
        <a href="<?php echo _WEB_ROOT; ?>" class="text-decoration-none">
            <h3 class="mb-4 text-white fw-bold text-center">Đăng nhập</h3>
        </a>

        <?php if (!empty($thong_bao)): ?>
            <div class="alert alert-danger text-center border-0 mb-4"><?php echo $thong_bao; ?></div>
        <?php endif; ?>

        <?php if (!empty($msg_success)): ?>
            <div class="alert alert-success alert-dismissible fade show text-center border-0 mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $msg_success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label text-white-50 small">Địa chỉ Email</label>
                <input name="email" type="email" class="form-control bg-dark text-white border-secondary" placeholder="email@example.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label text-white-50 small">Mật khẩu</label>
                <input name="matkhau" type="password" class="form-control bg-dark text-white border-secondary" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill">ĐĂNG NHẬP</button>
        </form>

        <div class="d-flex justify-content-between mt-4">
            <a href="<?php echo _WEB_ROOT; ?>/quen-mat-khau" class="text-primary text-decoration-none small">Quên mật khẩu?</a>
            <a href="<?php echo _WEB_ROOT; ?>/dangky" class="text-white-50 text-decoration-none small">Tạo tài khoản mới</a>
        </div>
    </div>
</div>

<script>
// Tự động ẩn các alert thành công sau 5 giây
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert-success');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
