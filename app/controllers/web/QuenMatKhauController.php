<?php

class QuenMatKhauController extends Controller
{
    private $data = [];
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model("web", "NguoidungModel");
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $user = $this->userModel->checkEmailExit($email);

            if ($user) {
                // Logic gửi mail khôi phục sẽ ở đây
                $this->data['sub_content']['thong_bao'] = "Yêu cầu đã được gửi! Vui lòng kiểm tra email của bạn.";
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
}
