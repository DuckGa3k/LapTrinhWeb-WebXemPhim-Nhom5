<?php
    class DanhGia extends Controller{
        private $DanhGiaModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->DanhGiaModel = $this->model("admin","DanhGiaModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "danhgia/index";
            $this->data['title'] = "Danh sách đánh giá";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_css'][1] = 'danhgia';
            $this->data['custom_js'][0] = 'pagination';
            $search_conditions = [];
            if(isset($_GET['noi-dung-danh-gia'])){
                if(!empty($_GET['noi-dung-danh-gia']))
                    array_push($search_conditions, ['dg.Noidung',"LIKE",htmlspecialchars(trim($_GET['noi-dung-danh-gia']))]);
            }
            if(isset($_GET['ma-phim'])){
                if(!empty($_GET['ma-phim']))
                    array_push($search_conditions, ['p.Maphim',"=",htmlspecialchars(trim($_GET['ma-phim']))]);
            }
            if(isset($_GET['ten-phim'])){
                if(!empty($_GET['ten-phim']))
                    array_push($search_conditions, ['p.Tenphim',"LIKE",htmlspecialchars(trim($_GET['ten-phim']))]);
            }
            if(isset($_GET['ma-nguoi-dung'])){
                if(!empty($_GET['ma-nguoi-dung']))
                    array_push($search_conditions, ['dg.Manguoidung',"=",htmlspecialchars(trim($_GET['ma-nguoi-dung']))]);
            }
            if(isset($_GET['xep-hang'])){
                if(!empty($_GET['xep-hang']))
                    array_push($search_conditions, ['dg.Xephang',"=",htmlspecialchars(trim($_GET['xep-hang']))]);
            }
            // print_r($search_conditions);
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 8;
            $so_danh_gia = $this->DanhGiaModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_danh_gia/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsDanhGia = $this->DanhGiaModel->layDSDanhGia($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsDanhGia = $this->DanhGiaModel->layDSDanhGia($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsDanhGia'] = $dsDanhGia;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_danh_gia'] = $so_danh_gia;
            $this->render("layouts/admin_layout", $this->data);
        }
    }