<?php
if (file_exists(_DIR_ROOT . "/helper/CloudinaryHelper.php")) {
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
}

class TTCaNhan extends Controller {
    private $TTCaNhanModel;
    private $data = [];

    public function __construct() {
        try {
            $this->TTCaNhanModel = $this->model("web", "TTCaNhanModel");
        } catch (Exception $e) {
            $this->TTCaNhanModel = null;
        }
    }

    // Trang chủ cá nhân
    public function index() {
        $this->data['title'] = "Trang thông tin cá nhân";
        $this->data['content'] = "web/thongtincanhan/index"; 
        $this->data['custom_css'] = ["header", "footer", "thongtincanhan"];

        // Bắt đầu đóng gói hộp dữ liệu theo chuẩn của nhóm bro để nuôi dòng 32 file layout
        $this->data['sub_content'] = [];

        // Kiểm tra xem Session đăng nhập thực tế của hệ thống có tồn tại không
        if (isset($_SESSION['manguoidung']) && !empty($_SESSION['manguoidung'])) {
            $manguoidung = $_SESSION['manguoidung'];
            
            if ($this->TTCaNhanModel != null) {
                $this->data['sub_content']['is_logged_in'] = true;
                
                // Lấy dữ liệu thực tế 100% từ Database dựa trên file SQL của nhóm bro
                $this->data['sub_content']['user'] = $this->TTCaNhanModel->getUserInfo($manguoidung);
                $this->data['sub_content']['watchlist'] = $this->TTCaNhanModel->getWatchlist($manguoidung);
                $this->data['sub_content']['lichsu'] = $this->TTCaNhanModel->getLichSu($manguoidung);
            }
        } else {
            // Nếu chưa có session sinh ra -> Trả về false để hiện màn hình trống có nút bấm
            $this->data['sub_content']['is_logged_in'] = false;
        }

        $this->render("layouts/client_layout", $this->data);
    }

    // ==========================================================================
    // LOGIC GIẢ LẬP ĐĂNG NHẬP NHANH ĐỂ PHỤC VỤ MINH ĐỨC TEST HỆ THỐNG
    // ==========================================================================
    
    // Link kích hoạt đăng nhập: gõ /ttcanhan/loginTest
    public function loginTest() {
        // Ép hệ thống nhận diện là tài khoản Nguyen Van A (Manguoidung = 1) trong SQL của nhóm bro
        $_SESSION['manguoidung'] = 1; 
        
        // Quay trở lại trang thông tin cá nhân để xem kết quả đổ dữ liệu DB
        header("Location: " . _WEB_ROOT . "/ttcanhan");
        exit();
    }

    // Link kích hoạt đăng xuất: gõ /ttcanhan/logoutTest
    public function logoutTest() {
        // Hủy bỏ biến phiên làm việc cá nhân
        unset($_SESSION['manguoidung']);
        
        // Quay trở lại trang cá nhân để nghiệm thu màn hình trống bảo mật có 2 nút bấm
        header("Location: " . _WEB_ROOT . "/ttcanhan");
        exit();
    }

    // ==========================================================================
    // CÁC LOGIC HÀNH ĐỘNG TƯƠNG TÁC THỰC TẾ TRÊN DATABASE
    // ==========================================================================

    // Cập nhật hồ sơ
    public function update() {
        if (isset($_SESSION['manguoidung']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $manguoidung = $_SESSION['manguoidung'];
            $updateData = [
                'Tenhienthi' => $_POST['tenhienthi'],
                'Email'      => $_POST['email'],
                'SDT'        => $_POST['sdt'],
                'Gioitinh'   => $_POST['gioitinh'],
                'Ngaysinh'   => $_POST['ngaysinh']
            ];

            if (isset($_FILES['avatar']) && !empty($_FILES['avatar']['tmp_name'])) {
                $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '';
                $apiKey = $_ENV['CLOUDINARY_API_KEY'] ?? '';
                $apiSecret = $_ENV['CLOUDINARY_API_SECRET'] ?? '';

                if (!empty($cloudName) && !empty($apiKey) && !empty($apiSecret)) {
                    $timestamp = time();
                    $params = "folder=avatars&timestamp=" . $timestamp . $apiSecret;
                    $signature = sha1($params);
                    $url = "https://api.cloudinary.com/v1_1/" . $cloudName . "/image/upload";

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, [
                        'file' => new CURLFile($_FILES['avatar']['tmp_name']),
                        'api_key' => $apiKey,
                        'timestamp' => $timestamp,
                        'signature' => $signature,
                        'folder' => 'avatars'
                    ]);

                    $response = curl_exec($ch);
                    curl_close($ch);

                    if ($response) {
                        $result = json_decode($response, true);
                        if (isset($result['secure_url'])) {
                            $updateData['Avatar'] = $result['secure_url']; 
                        }
                    }
                }
            }
            if ($this->TTCaNhanModel != null) {
                $this->TTCaNhanModel->updateProfile($manguoidung, $updateData);
            }
        }
        header("Location: " . _WEB_ROOT . "/ttcanhan");
        exit();
    }

    // Xóa phim khỏi Watchlist thực tế
    public function xoaWatchlist($maphim = 0) {
        if (isset($_SESSION['manguoidung']) && $maphim > 0 && $this->TTCaNhanModel != null) {
            $this->TTCaNhanModel->deleteFromWatchlist($_SESSION['manguoidung'], $maphim);
        }
        header("Location: " . _WEB_ROOT . "/ttcanhan");
        exit();
    }

    // Xóa dòng lịch sử xem thực tế
    public function xoaLichSu($malichsuxem = 0) {
        if (isset($_SESSION['manguoidung']) && $malichsuxem > 0 && $this->TTCaNhanModel != null) {
            $this->TTCaNhanModel->deleteFromLichSu($_SESSION['manguoidung'], $malichsuxem);
        }
        header("Location: " . _WEB_ROOT . "/ttcanhan");
        exit();
    }
}
