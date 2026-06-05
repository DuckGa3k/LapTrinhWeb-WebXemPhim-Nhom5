<?php
    class BaoLoi extends Controller{
        private $BaoLoiModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->BaoLoiModel = $this->model("admin","BaoLoiModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "baoloi/index";
            $this->data['title'] = "Quản lý báo lỗi";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_css'][1] = 'baoloi';
            $this->data['custom_js'][1] = 'baoloi';
            $this->data['custom_js'][0] = 'pagination';
            $search_conditions = [];
            if(isset($_GET['noi-dung-bao-loi'])){
                if(!empty($_GET['noi-dung-bao-loi']))
                    array_push($search_conditions, ['bl.Noidung',"LIKE",htmlspecialchars(trim($_GET['noi-dung-bao-loi']))]);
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
                    array_push($search_conditions, ['bl.Manguoidung',"=",htmlspecialchars(trim($_GET['ma-nguoi-dung']))]);
            }
            if(isset($_GET['trang-thai'])){
                if($_GET['trang-thai'] == "0" || $_GET['trang-thai'] == "1")
                    array_push($search_conditions, ['bl.Trangthai',"=",htmlspecialchars($_GET['trang-thai'])]);
            }
            // print_r($search_conditions);
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 5;
            $so_bao_loi = $this->BaoLoiModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_bao_loi/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsBaoLoi = $this->BaoLoiModel->layDSBaoLoi($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsBaoLoi = $this->BaoLoiModel->layDSBaoLoi($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsBaoLoi'] = $dsBaoLoi;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_bao_loi'] = $so_bao_loi;
            $this->render("layouts/admin_layout", $this->data);
        }
        public function capnhattrangthai($ma_bao_loi){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            if(filter_var($ma_bao_loi, FILTER_VALIDATE_INT) == false){
                $response['message'] = "Mã báo lỗi không hợp lệ";
            }elseif($this->BaoLoiModel->layBaoLoiTheoMa($ma_bao_loi) === false){
                $response['message'] = "Không tìm thấy báo lỗi có mã " . $ma_bao_loi;
            }else{
                $this->BaoLoiModel->capNhatTrangThai($ma_bao_loi);
                $response['message'] = "Đã cập nhật trạng thái báo lỗi thành Đã xử lý";
                $response['status'] = true;
            }
            echo json_encode($response);
        }
    }