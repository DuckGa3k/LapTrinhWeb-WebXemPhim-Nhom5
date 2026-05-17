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

    // Trang chủ cá nhân - ĐÃ ĐẬP BỎ LOGIC LOGIN, LUÔN HIỂN THỊ DỮ LIỆU
    // Trang chủ cá nhân - Đã đồng bộ chuẩn đường dẫn theo file layout của nhóm
    public function index() {
        $this->data['title'] = "Trang thông tin cá nhân";
        
        // ĐÃ SỬA: Bỏ "web/" ở đầu vì file layout dòng 31 đã tự nối chuỗi "web/" rồi
        $this->data['content'] = "thongtincanhan/index"; 
        
        $this->data['custom_css'] = ["header", "footer", "thongtincanhan"];

        // ĐỐI ỨNG BIẾN: Đổi từ 'sub_content' trong mảng data sang gán trực tiếp để nuôi layout
        $manguoidung = isset($_SESSION['manguoidung']) ? $_SESSION['manguoidung'] : 1;
        
        // Kho dữ liệu giả lập dự phòng (Replacement Data) phòng khi DB lỗi
        $backupUser = [
            'Manguoidung' => 1,
            'Tenhienthi' => 'Nguyen Van A (Demo công khai)',
            'Gioitinh' => 'Nam',
            'Email' => 'nguyenvana_1995@example.com',
            'SDT' => '0912345678',
            'Vaitro' => 'Thành viên',
            'Avatar' => 'https://res.cloudinary.com/demo/image/upload/v1312461204/sample.jpg',
            'Ngaytao' => '2026-04-26',
            'Ngaysinh' => '1995-01-12'
        ];

        $backupWatchlist = [
            [
                'Maphim' => 1,
                'Tenphim' => '5 Centimeters per Second',
                'poster_public_id' => 'poster_aanfb7',
                'Thoigianluu' => '2026-05-03 11:17:18'
            ],
            [
                'Maphim' => 2,
                'Tenphim' => 'Classroom of the Elite Season 4',
                'poster_public_id' => 'poster_r1th19',
                'Thoigianluu' => '2026-05-03 11:17:18'
            ]
        ];

        $backupLichSu = [
            [
                'Maphim' => 4,
                'Tenphim' => 'Spy x Family',
                'poster_public_id' => 'poster_jnaqpl',
                'Tentapphim' => 'Tập 1',
                'Sotapphim' => 1,
                'Capnhatgannhat' => '2026-05-03 13:18:18',
                'Malichsuxem' => 1
            ]
        ];

        // Khởi tạo mảng sub_content rỗng trong data
        $this->data['sub_content'] = [];

        if ($this->TTCaNhanModel != null) {
            $dbUser = $this->TTCaNhanModel->getUserInfo($manguoidung);
            $this->data['sub_content']['user'] = !empty($dbUser) ? $dbUser : $backupUser;

            $dbWatchlist = $this->TTCaNhanModel->getWatchlist($manguoidung);
            $this->data['sub_content']['watchlist'] = !empty($dbWatchlist) ? $dbWatchlist : $backupWatchlist;

            $dbLichSu = $this->TTCaNhanModel->getLichSu($manguoidung);
            $this->data['sub_content']['lichsu'] = !empty($dbLichSu) ? $dbLichSu : $backupLichSu;
        } else {
            $this->data['sub_content']['user'] = $backupUser;
            $this->data['sub_content']['watchlist'] = $backupWatchlist;
            $this->data['sub_content']['lichsu'] = $backupLichSu;
        }

        // Tiến hành render ra Layout chung
        $this->render("layouts/client_layout", $this->data);
    }
}
