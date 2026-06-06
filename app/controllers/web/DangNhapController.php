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
        // Kiểm tra và lấy thông báo thành công từ session (từ trang Đăng ký hoặc Quên mật khẩu)
        if (isset($_SESSION['register_success'])) {
            $this->data['sub_content']['msg_success'] = $_SESSION['register_success'];
            unset($_SESSION['register_success']);
        }
        if (isset($_SESSION['password_reset_success'])) {
            $this->data['sub_content']['msg_success'] = $_SESSION['password_reset_success'];
            unset($_SESSION['password_reset_success']);
        }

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
                    // Lưu thông báo đăng nhập thành công vào session để hiển thị ở trang tiếp theo
                    $_SESSION['login_success'] = "Chào mừng " . $user['Tenhienthi'] . ", bạn đã đăng nhập thành công!";

                    // Kiểm tra vai trò của người dùng
                    if ($user['Vaitro'] === 'Admin') {
                        // Chỉ gán admin_id nếu vai trò là Admin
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
