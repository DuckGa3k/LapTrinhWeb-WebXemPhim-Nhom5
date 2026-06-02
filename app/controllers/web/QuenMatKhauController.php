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
            $email = $_POST['email'] ?? '';
            $matkhau = $_POST['matkhau'] ?? '';
            $matkhau_confirm = $_POST['matkhau_confirm'] ?? '';

            $user = $this->userModel->checkEmailExit($email);

            if ($user) {
                if (empty($matkhau)) {
                    $this->data['sub_content']['thong_bao'] = "Vui lòng nhập mật khẩu mới!";
                } elseif ($matkhau !== $matkhau_confirm) {
                    $this->data['sub_content']['thong_bao'] = "Mật khẩu xác nhận không khớp!";
                } else {
                    $status = $this->userModel->updatePassword($email, $matkhau);
                    if ($status) {
                        $this->data['sub_content']['thong_bao'] = "Cập nhật mật khẩu thành công!";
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

            $user = $this->userModel->checkEmailExit($email);

            if ($user) {
                $status = $this->userModel->updatePassword($email, $new_password);
                if ($status) {
                    echo json_encode(['success' => true, 'message' => 'Cập nhật mật khẩu thành công!']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại!']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Email này không tồn tại trong hệ thống!']);
            }
        }
    }
}
