<?php

class DangNhapController extends Controller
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
            $email = $_POST['email'];
            $password = $_POST['matkhau'];

            $user = $this->userModel->getUserByEmail($email);

            if ($user) {
                // Kiểm tra mật khẩu (hỗ trợ cả hash và văn bản thuần cho dữ liệu mẫu)
                $checkPass = false;
                if (password_verify($password, $user['Matkhau'])) {
                    $checkPass = true;
                } elseif ($password === $user['Matkhau']) {
                    $checkPass = true;
                }

                if ($checkPass) {
                    $_SESSION['user_login'] = $user;
                    
                    // Kiểm tra vai trò của người dùng
                    if ($user['Vaitro'] === 'Admin') {
                        // Nếu là Admin, chuyển hướng vào trang Dashboard của Admin
                        $_SESSION['admin_id'] = $user;
                        header("Location: " . _WEB_ROOT . "/admin/dashboard");
                    } else {
                        // Nếu là Thành viên bình thường, về trang chủ
                        header("Location: " . _WEB_ROOT . "/trangchu");
                    }
                    exit;
                } else {
                    $this->data['sub_content']['thong_bao'] = "Email hoặc mật khẩu không chính xác!";
                }
            } else {
                $this->data['sub_content']['thong_bao'] = "Email hoặc mật khẩu không chính xác!";
            }
        }

        $this->data['content'] = 'dangnhap/index';
        $this->data['title'] = 'Đăng nhập';
        if (!isset($this->data['sub_content'])) {
            $this->data['sub_content'] = [];
        }
        $this->render('layouts/auth_layout', $this->data);
    }
}
