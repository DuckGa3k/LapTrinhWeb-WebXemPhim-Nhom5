<?php
    class QuocGia extends Controller{
        private $QuocGiaModel;
        private $PhimModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->QuocGiaModel = $this->model("admin","QuocGiaModel");
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            // echo '<pre>'; print_r($this->ChiTietTheLoaiModel); echo '</pre>';
            $this->data['content'] = "quocgia/index";
            $this->data['title'] = "Quản lý quốc gia";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_css'][1] = 'quocgia';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_js'][1] = 'quocgia';
            // Tạo điều kiện lọc
            $search_conditions = [];
            if(isset($_GET['ten-quoc-gia'])){
                if(!empty($_GET['ten-quoc-gia']))
                    array_push($search_conditions, ['Tenquocgia',"LIKE",htmlspecialchars(trim($_GET['ten-quoc-gia']))]);
            }
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 10;
            $so_quoc_gia = $this->QuocGiaModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_quoc_gia/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsQuocGia = $this->QuocGiaModel->layDSQuocGia($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsQuocGia = $this->QuocGiaModel->layDSQuocGia($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsQuocGia'] = $dsQuocGia;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_quoc_gia'] = $so_quoc_gia;
            $this->render("layouts/admin_layout", $this->data);
        }
        public function themquocgia(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            // Chuyển đổi JSON thành mảng PHP
            $data = json_decode($json, true);
            $response['status'] = false;
            if($data){
                $ten_quoc_gia = htmlspecialchars($data['ten_quoc_gia']);
                if(empty(trim($ten_quoc_gia))){
                    $response['message'] = "Bạn chưa điền tên quốc gia";
                    $response['error_ten_quoc_gia'] = "Bạn chưa điền tên quốc gia";
                    echo json_encode($response);
                    return;
                }
                if(!empty($this->QuocGiaModel->tenQuocGiaDaTonTai($ten_quoc_gia))){
                    $response['message'] = "Tên quốc gia đã tồn tại";
                    $response['error_ten_quoc_gia'] = "Tên quốc gia đã tồn tại";
                    echo json_encode($response);
                    return;
                }
                if(!$this->QuocGiaModel->themQuocGia($ten_quoc_gia)){
                    $response['message'] = "Có lỗi khi thêm quốc gia";
                }else{
                    $response['status'] = true;
                    $response['message'] = "Thêm quốc gia mới thành công";
                }
                
            }else{
                 $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
        public function suaquocgia(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $response['status'] = false;
            if($data){
                $ma_quoc_gia = $data['ma_quoc_gia'];
                $ten_quoc_gia = htmlspecialchars($data['ten_quoc_gia']);
                if(empty(trim($ten_quoc_gia))){
                    $response['message'] = "Tên quốc gia không được để trống";
                    echo json_encode($response);
                    return;
                }
                if($this->QuocGiaModel->layQuocGiaTheoMa($ma_quoc_gia) === false){
                    $response['message'] = "Không tìm thấy quốc gia có mã {$ma_quoc_gia}, có thể nó đã bị xóa hoặc dữ liệu gửi lên không hợp lệ";
                    echo json_encode($response);
                    return;
                }
                if(!empty($this->QuocGiaModel->tenQuocGiaDaTonTaiVaKhacMaQuocGia($ma_quoc_gia, $ten_quoc_gia))){
                    $response['message'] = "Tên quốc gia mới trùng với tên đã có trong cơ sở dữ liệu";
                    echo json_encode($response);
                    return;
                }
                if($this->QuocGiaModel->suaQuocGia($ma_quoc_gia, $ten_quoc_gia)){
                    $response['status'] = true;
                    $response['message'] = "Sửa thành công";
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
        public function xoaquocgia(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $response['status'] = false;
            if($data){
                $ma_quoc_gia = $data['ma_quoc_gia'];
                $quoc_gia = $this->QuocGiaModel->layQuocGiaTheoMa($ma_quoc_gia);
                if($quoc_gia === false){
                    $response['message'] = "Không tìm thấy quốc gia có mã: " . $ma_quoc_gia;
                    echo json_encode($response);
                    return;
                }
                $so_phim_theo_quoc_gia = $this->PhimModel->laySoPhimTheoQuocGia($ma_quoc_gia);
                if($so_phim_theo_quoc_gia != 0){
                    $response['message'] = "Quốc gia đang được dùng ở {$so_phim_theo_quoc_gia} phim, không thể xóa";
                    echo json_encode($response);
                    return;
                }
                if($this->QuocGiaModel->xoaQuocGia($ma_quoc_gia)){
                    $response['status'] = true;
                    $response['message'] = "Xóa thành công";
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
    }