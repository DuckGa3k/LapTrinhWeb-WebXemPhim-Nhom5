<?php

class DangKyController extends Controller
{
    private $data = [];
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model("web", "NguoidungModel");
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $postData = $_POST;
            
            // Kiểm tra mật khẩu khớp
            if ($postData['matkhau'] !== $postData['matkhau_confirm']) {
                $this->data['sub_content']['thong_bao'] = "Mật khẩu xác nhận không khớp!";
            } 
            // Kiểm tra email tồn tại
            elseif ($this->userModel->checkEmailExit($postData['email'])) {
                $this->data['sub_content']['thong_bao'] = "Email này đã được đăng ký!";
            } 
            else {
                $status = $this->userModel->register($postData);
                if ($status) {
                    // Đăng ký thành công, chuyển hướng sang đăng nhập
                    header("Location: " . _WEB_ROOT . "/dangnhap");
                    exit;
                } else {
                    $this->data['sub_content']['thong_bao'] = "Có lỗi xảy ra, vui lòng thử lại!";
                }
            }
        }

        $this->data['content'] = 'dangky/index';
        $this->data['title'] = 'Đăng ký';
        if (!isset($this->data['sub_content'])) {
            $this->data['sub_content'] = [];
        }
        $this->render('layouts/auth_layout', $this->data);
    }
}
