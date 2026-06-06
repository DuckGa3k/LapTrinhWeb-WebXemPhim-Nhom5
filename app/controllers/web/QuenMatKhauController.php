<?php

class QuenMatKhauController extends Controller
{
    private $data = [];
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model("web", "NguoidungModel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $matkhau = $_POST['matkhau'] ?? '';
            $matkhau_confirm = $_POST['matkhau_confirm'] ?? '';

            $user = $this->userModel->getUserByEmail($email);

            if ($user) {
                if (empty($matkhau)) {
                    $this->data['sub_content']['thong_bao'] = "Vui lòng nhập mật khẩu mới!";
                } elseif ($matkhau !== $matkhau_confirm) {
                    $this->data['sub_content']['thong_bao'] = "Mật khẩu xác nhận không khớp!";
                }
                elseif ($matkhau === $user['Matkhau'] || password_verify($matkhau, $user['Matkhau'])) {
                    $this->data['sub_content']['thong_bao'] = "Mật khẩu mới không được trùng với mật khẩu cũ!";
                }else {
                    $status = $this->userModel->updatePassword($email, $matkhau);
                    if ($status) {
                        $_SESSION['password_reset_success'] = "Cập nhật mật khẩu thành công! Hãy đăng nhập bằng mật khẩu mới của bạn.";
                        header("Location: " . _WEB_ROOT . "/dangnhap");
                        exit;
                    } else {
                        $this->data['sub_content']['thong_bao'] = "Có lỗi xảy ra, vui lòng thử lại!";
                    }
                }
            } else {
                $this->data['sub_content']['thong_bao'] = "Email này không tồn tại trong hệ thống!";
            }
        }

        $this->data['content'] = 'quenmatkhau/index';
        $this->data['title'] = 'Quên mật khẩu';
        if (!isset($this->data['sub_content'])) {
            $this->data['sub_content'] = [];
        }
        $this->render('layouts/auth_layout', $this->data);
    }
    public function resetPassword()
    {
        // Hàm này có thể được gọi qua AJAX để xử lý việc đặt lại mật khẩu
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $matkhau_confirm = $_POST['matkhau_confirm'] ?? '';

            $user = $this->userModel->getUserByEmail($email);

            if ($user) {
                if ($new_password === $user['Matkhau'] || password_verify($new_password, $user['Matkhau'])) {
                    echo json_encode(['success' => false, 'message' => 'Mật khẩu mới không được trùng với mật khẩu cũ!']);
                } else {
                    $status = $this->userModel->updatePassword($email, $new_password);
                    if ($status) {
                        echo json_encode(['success' => true, 'message' => 'Cập nhật mật khẩu thành công!']);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại!']);
                    }
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Email này không tồn tại trong hệ thống!']);
            }
        }
    }
}
