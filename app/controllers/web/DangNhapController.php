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

            if ($user && password_verify($password, $user['Matkhau'])) {
                // Lưu thông tin vào Session
                $_SESSION['user_login'] = $user;
                header("Location: " . _WEB_ROOT . "/trangchu");
                exit;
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
