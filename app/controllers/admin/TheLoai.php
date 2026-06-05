<?php
    class TheLoai extends Controller{
        private $TheLoaiModel;
        private $ChiTietTheLoaiModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->TheLoaiModel = $this->model("admin","TheLoaiModel");
            $this->ChiTietTheLoaiModel = $this->model("admin","ChiTietTheLoaiModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "theloai/index";
            $this->data['title'] = "Quản lý thể loại";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_css'][1] = 'theloai';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_js'][1] = 'theloai';
            // Tạo điều kiện lọc
            $search_conditions = [];
            if(isset($_GET['ten-the-loai'])){
                if(!empty($_GET['ten-the-loai']))
                    array_push($search_conditions, ['Tentheloai',"LIKE",htmlspecialchars(trim($_GET['ten-the-loai']))]);
            }
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 10;
            $so_the_loai = $this->TheLoaiModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_the_loai/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsTheLoai = $this->TheLoaiModel->layDSTheLoai($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsTheLoai = $this->TheLoaiModel->layDSTheLoai($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsTheLoai'] = $dsTheLoai;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_the_loai'] = $so_the_loai;
            $this->render("layouts/admin_layout", $this->data);
        }
        public function themtheloai(){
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
                $ten_the_loai = htmlspecialchars($data['ten_the_loai']);
                if(empty(trim($ten_the_loai))){
                    $response['message'] = "Bạn chưa điền tên thể loại";
                    $response['error_ten_the_loai'] = "Bạn chưa điền tên thể loại";
                    echo json_encode($response);
                    return;
                }
                if(!empty($this->TheLoaiModel->tenTheLoaiDaTonTai($ten_the_loai))){
                    $response['message'] = "Tên thể loại đã tồn tại";
                    $response['error_ten_the_loai'] = "Tên thể loại đã tồn tại";
                    echo json_encode($response);
                    return;
                }
                if(!$this->TheLoaiModel->themTheLoai($ten_the_loai)){
                    $response['message'] = "Có lỗi khi thêm thể loại";
                }else{
                    $response['status'] = true;
                    $response['message'] = "Thêm thể loại mới thành công";
                }
                
            }else{
                 $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
        public function suatheloai(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $response['status'] = false;
            if($data){
                $ma_the_loai = $data['ma_the_loai'];
                $ten_the_loai = htmlspecialchars($data['ten_the_loai']);
                if(empty(trim($ten_the_loai))){
                    $response['message'] = "Tên thể loại không được để trống";
                    echo json_encode($response);
                    return;
                }
                if($this->TheLoaiModel->layTheLoaiTheoMa($ma_the_loai) === false){
                    $response['message'] = "Không tìm thấy thể loại có mã {$ma_the_loai}, có thể nó đã bị xóa hoặc dữ liệu gửi lên không hợp lệ";
                    echo json_encode($response);
                    return;
                }
                if(!empty($this->TheLoaiModel->tenTheLoaiDaTonTaiVaKhacMaTheLoai($ma_the_loai, $ten_the_loai))){
                    $response['message'] = "Tên thể loại mới trùng với tên đã có trong cơ sở dữ liệu";
                    echo json_encode($response);
                    return;
                }
                if($this->TheLoaiModel->suaTheLoai($ma_the_loai, $ten_the_loai)){
                    $response['status'] = true;
                    $response['message'] = "Sửa thành công";
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
        public function xoatheloai(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $response['status'] = false;
            if($data){
                $ma_the_loai = $data['ma_the_loai'];
                $the_loai = $this->TheLoaiModel->layTheLoaiTheoMa($ma_the_loai);
                if($the_loai === false){
                    $response['message'] = "Không tìm thấy thể loại có mã: " . $ma_the_loai;
                    echo json_encode($response);
                    return;
                }
                $so_phim_theo_the_loai = $this->ChiTietTheLoaiModel->laySoPhimTheoTheLoai($ma_the_loai);
                if($so_phim_theo_the_loai != 0){
                    $response['message'] = "Thể loại đang được dùng ở {$so_phim_theo_the_loai} phim, không thể xóa";
                    echo json_encode($response);
                    return;
                }
                if($this->TheLoaiModel->xoaTheLoai($ma_the_loai)){
                    $response['status'] = true;
                    $response['message'] = "Xóa thành công";
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
    }