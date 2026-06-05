<?php
    class BinhLuan extends Controller{
        private $BaoCaoBinhLuanModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->BaoCaoBinhLuanModel = $this->model("admin","BaoCaoBinhLuanModel");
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
            $this->data['custom_js'][1] = 'binhluan';
            // Tạo điều kiện lọc
            $search_conditions = [];
            if(isset($_GET['ly-do-bao-cao'])){
                if(!empty($_GET['ly-do-bao-cao']))
                    array_push($search_conditions, ['bcbl.Noidung',"LIKE",htmlspecialchars(trim($_GET['ly-do-bao-cao']))]);
            }
            if(isset($_GET['ma-nguoi-bi-bao-cao'])){
                if(!empty($_GET['ma-nguoi-bi-bao-cao']))
                    array_push($search_conditions, ['bl.Manguoidung',"=",htmlspecialchars(trim($_GET['ma-nguoi-bi-bao-cao']))]);
            }
            if(isset($_GET['trang-thai'])){
                if($_GET['trang-thai'] == "0" || $_GET['trang-thai'] == "1")
                    array_push($search_conditions, ['bcbl.Trangthai',"=",htmlspecialchars($_GET['trang-thai'])]);
            }
            $so_ban_ghi_moi_trang = 5;
            $so_bao_cao_binh_luan = $this->BaoCaoBinhLuanModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_bao_cao_binh_luan/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsBaoCaoBinhLuan = $this->BaoCaoBinhLuanModel->layDSBaoCaoBinhLuan($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsBaoCaoBinhLuan = $this->BaoCaoBinhLuanModel->layDSBaoCaoBinhLuan($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            $this->data['sub_content']['dsBaoCaoBinhLuan'] = $dsBaoCaoBinhLuan;
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_bao_cao_binh_luan'] = $so_bao_cao_binh_luan;
            $this->render("layouts/admin_layout", $this->data);
        }
        public function layCuocTroChuyen($ma_binh_luan){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $result = $this->BaoCaoBinhLuanModel->laBinhLuanCha($ma_binh_luan);
            if($result === false){
                echo json_encode(["message"=>"Không tìm thấy bình luận có mã " . $ma_binh_luan . ", có thể nó đã bị xóa hoặc dữ liệu gửi lên không hợp lệ"]);
                exit;
            }
            $ma_binh_luan_cha = $result['Mabinhluancha'];
            if(is_null($ma_binh_luan_cha)){
                // nếu mã bình luận cha của bình luận đang xét là null cho thấy bình luận đó là bình luận cha
                // thì ta lấy bình luận con theo mã bình luận gửi lên luôn
                $response['binh_luan_cha'] = $this->BaoCaoBinhLuanModel->layBinhLuanTheoMa($ma_binh_luan); 
                $response['binh_luan_con'] = $this->BaoCaoBinhLuanModel->layBinhLuanCon($ma_binh_luan);
            }else{
                // nếu khác null thì bình luận đang xét là bình luận con, cần lấy thông tin về bình luận cha trước
                $response['binh_luan_cha'] = $this->BaoCaoBinhLuanModel->layBinhLuanTheoMa($ma_binh_luan_cha);
                $response['binh_luan_con'] = $this->BaoCaoBinhLuanModel->layBinhLuanCon($ma_binh_luan_cha);
            }
            
            echo json_encode($response);
        }
        public function capnhatbaoloi($ma_nguoi_bao_cao, $ma_binh_luan){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $this->BaoCaoBinhLuanModel->capNhatTrangThaiBaoCao($ma_nguoi_bao_cao, $ma_binh_luan);
            $response['message'] = "Đã cập nhật trạng thái báo lỗi thành Đã xử lý";
            $response['status'] = true;
            echo json_encode($response);
        }
        public function anbinhluanbibaocao($ma_binh_luan){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $result = $this->BaoCaoBinhLuanModel->laBinhLuanCha($ma_binh_luan);
            if($result === false){
                echo json_encode(["message"=>"Không tìm thấy bình luận có mã " . $ma_binh_luan . ", có thể nó đã bị xóa hoặc dữ liệu gửi lên không hợp lệ"]);
                exit;
            }
            $ma_binh_luan_cha = $result['Mabinhluancha'];
            if(is_null($ma_binh_luan_cha)){ // nếu mã bình luận cha null thì nó là bình luận cha, phải ẩn các bình luận con 
                $response['message'] = "Đã ẩn bình luận thành công!";
                $this->BaoCaoBinhLuanModel->anBinhLuanTheoMa($ma_binh_luan);
                $this->BaoCaoBinhLuanModel->anCacBinhLuanCon($ma_binh_luan);
            }else{ //ngược lại chỉ ẩn bình luận đó
                $response['message'] = "Đã ẩn bình luận thành công!";
                $this->BaoCaoBinhLuanModel->anBinhLuanTheoMa($ma_binh_luan);
            }
            $response['status'] = true;
            echo json_encode($response);
        }
    }