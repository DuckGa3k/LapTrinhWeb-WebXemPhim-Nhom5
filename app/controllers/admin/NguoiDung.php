<?php
    class NguoiDung extends Controller{
        private $NguoiDungModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->NguoiDungModel = $this->model("admin","NguoiDungModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "nguoidung/index";
            $this->data['title'] = "Quản lý người dùng";
            $this->data['custom_css'][] = "nguoidung";
            $this->data['custom_js'][] = "nguoidung";
            $this->data['custom_css'][] = 'pagination';
            $this->data['custom_js'][] = 'pagination';
            $search_conditions = [];
            if(isset($_GET['ma-nguoi-dung'])){
                if(!empty($_GET['ma-nguoi-dung']))
                    array_push($search_conditions, ['Manguoidung',"=",htmlspecialchars(trim($_GET['ma-nguoi-dung']))]);
            }
            if(isset($_GET['ten-hien-thi'])){
                if(!empty($_GET['ten-hien-thi']))
                    array_push($search_conditions, ['Tenhienthi',"LIKE",htmlspecialchars(trim($_GET['ten-hien-thi']))]);
            }
            if(isset($_GET['vai-tro'])){
                if(!empty($_GET['vai-tro']) && ($_GET['vai-tro'] == "Thành viên" || $_GET['vai-tro'] == "Admin"))
                    array_push($search_conditions, ['Vaitro',"=",htmlspecialchars(trim($_GET['vai-tro']))]);
            }
            if(isset($_GET['trang-thai'])){
                if($_GET['trang-thai'] == "0" || $_GET['trang-thai'] == "1")
                    array_push($search_conditions, ['Trangthai',"=",htmlspecialchars(trim($_GET['trang-thai']))]);
            }
            $so_ban_ghi_moi_trang = 8;
            $so_nguoi_dung = $this->NguoiDungModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_nguoi_dung/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsNguoiDung = $this->NguoiDungModel->layDSNguoiDung($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsNguoiDung = $this->NguoiDungModel->layDSNguoiDung($so_ban_ghi_moi_trang, 1, $search_conditions);
            }

            $this->data['sub_content']['dsNguoiDung'] = $dsNguoiDung;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_nguoi_dung'] = $so_nguoi_dung;
            $this->render("layouts/admin_layout", $this->data);
        }
        public function capnhattrangthai($ma_nguoi_dung){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            $user_info = $this->NguoiDungModel->layTrangThaiTaiKhoanHienTai($ma_nguoi_dung);
            if($user_info === false){
                $response['message'] = "Không tìm thấy người dùng có mã " . $ma_nguoi_dung;
            }elseif($user_info['Vaitro'] == "Admin"){
                $response['message'] = "Bạn không có quyền thay đổi trạng thái tài khoản của Admin khác";
            }else{
                if($user_info['Trangthai'] == 0){
                    $this->NguoiDungModel->capNhatTrangThai($ma_nguoi_dung, 1);
                }else{
                    $this->NguoiDungModel->capNhatTrangThai($ma_nguoi_dung, 0);
                }
                $response['status'] = true;
                $response['message'] = "Cập nhật trạng thái thành công";
            }
            echo json_encode($response);
        }
    }