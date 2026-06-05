<?php
    class BinhLuan extends Controller{
        private $BinhLuanModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->BinhLuanModel = $this->model("admin","BinhLuanModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "binhluan/index";
            $this->data['title'] = "Quản lý bình luận";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_css'][1] = 'binhluan';
            $this->data['custom_js'][0] = 'pagination';
            // Tạo điều kiện lọc
            $search_conditions = [];
            // if(isset($_GET['ten-the-loai'])){
            //     if(!empty($_GET['ten-the-loai']))
            //         array_push($search_conditions, ['Tentheloai',"LIKE",htmlspecialchars(trim($_GET['ten-the-loai']))]);
            // }
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 5;
            $so_binh_luan = $this->BinhLuanModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_binh_luan/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsBinhLuan = $this->BinhLuanModel->layDSBinhLuan($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsBinhLuan = $this->BinhLuanModel->layDSBinhLuan($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsBinhLuan'] = $dsBinhLuan;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->render("layouts/admin_layout", $this->data);
        }
    }