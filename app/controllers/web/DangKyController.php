<?php

class DangKyController extends Controller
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
        //thông báo thành công sau khi đăng ký 
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $postData = $_POST;
            $error = '';
            
            // 1. Kiểm tra các trường bắt buộc không được để trống
            if (empty($postData['tenhienthi']) || empty($postData['email']) || empty($postData['matkhau']) || empty($postData['sdt'])) {
                $error = "Vui lòng nhập đầy đủ các thông tin bắt buộc!";
            }
            // 2. Kiểm tra định dạng Email hợp lệ
            elseif (!filter_var($postData['email'], FILTER_VALIDATE_EMAIL)) {
                $error = "Định dạng email không hợp lệ!";
            }
            // 3. Kiểm tra độ dài mật khẩu (tối thiểu 6 ký tự)
            elseif (strlen($postData['matkhau']) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            }
            // 4. Kiểm tra mật khẩu xác nhận khớp
            elseif ($postData['matkhau'] !== $postData['matkhau_confirm']) {
                $error = "Mật khẩu xác nhận không khớp!";
            }
            // 5. Kiểm tra định dạng số điện thoại (10-11 chữ số)
            elseif (!preg_match('/^[0-9]{10,11}$/', $postData['sdt'])) {
                $error = "Số điện thoại không hợp lệ (phải là số và từ 10-11 ký tự)!";
            }
            // 6. Kiểm tra email đã tồn tại trong hệ thống chưa
            elseif ($this->userModel->checkEmailExit($postData['email'])) {
                $error = "Email này đã được sử dụng bởi một tài khoản khác!";
            } 

            // 7. Kiểm tra ngày sinh nếu có nhập (tách riêng để tránh bị skip logic đăng ký)
            if (empty($error) && !empty($postData['ngaysinh'])) {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $postData['ngaysinh'])) {
                    $error = "Ngày sinh không hợp lệ (định dạng phải là YYYY-MM-DD)!";
                } else {
                    $birthDate = new DateTime($postData['ngaysinh']);
                    $today = new DateTime();
                    $age = $today->diff($birthDate)->y;
                    if ($age < 13) {
                        $error = "Bạn phải đủ 13 tuổi để đăng ký!";
                    } elseif ($age > 100) {
                        $error = "Ngày sinh không hợp lý!";
                    }
                }
            }

            // 8. Tiến hành đăng ký nếu không có lỗi nào
            if (empty($error)) {
                $status = $this->userModel->register($postData);
                if ($status) {
                    // Đăng ký thành công, chuyển hướng sang đăng nhập
                    $_SESSION['register_success'] = "Đăng ký tài khoản thành công! Vui lòng đăng nhập.";
                    header("Location: " . _WEB_ROOT . "/dangnhap");
                    exit;
                } else {
                    $error = "Có lỗi xảy ra trong quá trình lưu dữ liệu, vui lòng thử lại!";
                }
            }

            // Nếu có lỗi phát sinh trong quá trình kiểm tra
            if (!empty($error)) {
                $this->data['sub_content']['thong_bao'] = $error;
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
