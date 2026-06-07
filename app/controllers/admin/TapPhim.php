<?php
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file nếu cần dùng phương thức helper tạo URL này
    class TapPhim extends Controller{
        private $PhimModel;
        private $TapPhimModel;
        private $BaoLoiModel;
        private $LichSuXemModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->TapPhimModel = $this->model("admin","TapPhimModel");
            $this->BaoLoiModel = $this->model("admin","BaoLoiModel");
            $this->LichSuXemModel = $this->model("admin","LichSuXemModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function chitiettap($ma_phim){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "tapphim/index";
            $this->data['title'] = "Quản lý tập phim";
            // $this->data['custom_css'][] = 'pagination';
            // $this->data['custom_js'][] = 'pagination';
            $this->data['css_cdn'][] = "https://cdn.plyr.io/3.8.4/plyr.css";
            $this->data['js_cdn'][] = "https://cdn.plyr.io/3.8.4/plyr.js";
            $this->data['custom_css'][] = 'tapphim';
            $this->data['custom_css'][] = 'themphim';
            $this->data['custom_js'][] = 'tapphim';
            $this->data['custom_css'][] = 'pagination';
            $this->data['custom_js'][] = 'pagination';

            $search_conditions = [];
            if(isset($_GET['so-tap'])){
                if(!empty($_GET['so-tap']))
                    array_push($search_conditions, ['Sotapphim',"=",htmlspecialchars(trim($_GET['so-tap']))]);
            }
            if(isset($_GET['ma-tap-phim'])){
                if(!empty($_GET['ma-tap-phim']))
                    array_push($search_conditions, ['Matapphim',"=",htmlspecialchars(trim($_GET['ma-tap-phim']))]);
            }
            if(isset($_GET['ten-tap-phim'])){
                if(!empty($_GET['ten-tap-phim']))
                    array_push($search_conditions, ['Tentapphim',"LIKE",htmlspecialchars(trim($_GET['ten-tap-phim']))]);
            }
            if(isset($_GET['che-do-hien-thi'])){
                if($_GET['che-do-hien-thi'] == "0" || $_GET['che-do-hien-thi'] == "1")
                    array_push($search_conditions, ['Chedohienthi',"=",($_GET['che-do-hien-thi'])]);
            }
            $thong_tin_phim = $this->PhimModel->layPhimTheoMa($ma_phim);
            $so_ban_ghi_moi_trang = 5;
            $so_tap_phim = $this->TapPhimModel->laySoBanGhi($thong_tin_phim['Maphim'], $search_conditions);
            $so_trang = ceil($so_tap_phim/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            
            if($thong_tin_phim !== false){
                $thong_tin_phim['Sotaphienco'] = $this->TapPhimModel->layTongSoTapPhimTheoMaPhim($thong_tin_phim['Maphim']);
                $thong_tin_phim['Poster'] = CloudinaryHelper::getImageUrl($thong_tin_phim['poster_public_id']);
                if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                    $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                    $dsTapPhim = $this->TapPhimModel->layDSTapPhimTheoMaPhim($thong_tin_phim['Maphim'], $so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
                }else{
                    $dsTapPhim = $this->TapPhimModel->layDSTapPhimTheoMaPhim($thong_tin_phim['Maphim'], $so_ban_ghi_moi_trang, 1, $search_conditions);
                }
                foreach($dsTapPhim as $index=>&$tap_phim){
                    $dsTapPhim[$index]['VideoLink'] =  CloudinaryHelper::getVideoUrl($tap_phim['video_public_id']);
                }
                $this->data['sub_content']['dsTapPhim'] = $dsTapPhim;
            }
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_tap_phim'] = $so_tap_phim;
            $this->data['sub_content']['thong_tin_phim'] = $thong_tin_phim;
            $this->data['sub_content']['ma_phim'] = $ma_phim;
            
            $this->render("layouts/admin_layout", $this->data);
        }
        public function themtapphim(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            $response['postData'] = $_POST;
            $response['postFile'] = $_FILES;
            $validator = $this->validateTapPhim($_POST, $_FILES, false);
            $response['errors'] = $validator['errors'];
            $response['valid_data'] = $validator['valid_data'];
             if(!empty($validator['errors'])){
                $response['message'] = "Dữ liệu không hợp lệ, vui lòng kiểm tra lại!";
            }else{
                $valid_data = $validator['valid_data'];
                $result = $this->TapPhimModel->themTapPhim($valid_data);
                if($result['success']){ 
                    $ma_tap_phim = $result['ma_tap_phim'];
                    // tải video lên cloudinary
                    $upload_video_tap_phim_result = CloudinaryHelper::uploadResource($_FILES['video-tap-phim']['tmp_name'], "video");
                    if($upload_video_tap_phim_result['status'] == true){
                        $this->TapPhimModel->capNhatTapPhim(['video_public_id'=>$upload_video_tap_phim_result['public_id']], $ma_tap_phim);
                    }
                    $response['status'] = true;
                    $response['message'] = "Thêm tập phim mới thành công!";
                }else{
                    $response['message'] = "Có lỗi xảy ra khi lưu tập phim!";
                } 
            }

            echo json_encode($response);
        }
        private function validateTapPhim($post_data, $post_file, $is_update){
            $errors = [];
            $valid_data = [];

            // Kiểm tra mã phim
            if(!isset($post_data['ma-phim'])){
                $errors['ma_phim'] = "Chưa nhận được dữ liệu về mã phim";
                return ["errors"=>$errors, "valid_data"=>$valid_data];
            }elseif($this->PhimModel->layPhimTheoMa($post_data['ma-phim']) === false){
                $errors['ma_phim'] = "Không tìm thấy phim có mã " . $post_data['ma-phim'] . ", có thể nó đã bị xóa hoặc dữ liệu gửi lên không chính xác!";
                return ["errors"=>$errors, "valid_data"=>$valid_data];
            }else{
                $valid_data['ma_phim'] = $post_data['ma-phim'];
            }

            // Kiểm tra mã tập phim
            if($is_update){
                if(!isset($post_data['ma-tap-phim'])){
                    $errors['ma_tap_phim'] = "Chưa nhận được dữ liệu về mã tập phim";
                }elseif($this->TapPhimModel->layTapPhimTheoMa($post_data['ma-tap-phim']) === false){
                    $errors['ma_tap_phim'] = "Không tìm thấy tập phim có mã " . $post_data['ma-tap-phim'] . ", có thể nó đã bị xóa hoặc dữ liệu gửi lên không chính xác!";
                }else{
                    $valid_data['ma_tap_phim'] = $post_data['ma-tap-phim'];
                }
            }
            
            // Kiểm tra số tập phim
            if(!isset($post_data['so-tap-phim'])){
                $errors['so_tap_phim'] = "Chưa nhận được dữ liệu về số tập phim";
            }elseif(!filter_var($post_data['so-tap-phim'], FILTER_VALIDATE_INT)){
                $errors['so_tap_phim'] = "Số tập phim không hợp lệ (phải là số nguyên)";
            }elseif($post_data['so-tap-phim'] < 1 || $post_data['so-tap-phim'] > 100000){ 
                $errors['so_tap_phim'] = "Số tập phim phải nằm trong khoảng từ 1 đến 100000";
            }else{
                $co_trung_so_tap = false;
                if($is_update){
                    if($this->TapPhimModel->kiemTraSoTapPhimDaTonTaiVaKhacMaTapPhim($valid_data['ma_phim'], $post_data['ma-tap-phim'], $post_data['so-tap-phim'])){
                        $errors['so_tap_phim'] = "Số tập phim mới trùng với số tập phim đã có";
                        $co_trung_so_tap = true;
                    }
                }else{
                    if($this->TapPhimModel->kiemTraSoTapPhimDaTonTai($valid_data['ma_phim'], $post_data['so-tap-phim'])){
                        $errors['so_tap_phim'] = "Số tập phim đã tồn tại";
                        $co_trung_so_tap = true;
                    }
                }
                if(!$co_trung_so_tap){
                    $valid_data['so_tap_phim'] = $post_data['so-tap-phim'];
                } 
            }

            // Kiểm tra tên tập phim
            $valid_data['ten_tap_phim'] = "";
            if(isset($post_data['ten-tap-phim']) && !empty($post_data['ten-tap-phim'])){
                if(mb_strlen($post_data['ten-tap-phim']) > 100){ 
                    $errors['ten_tap_phim'] = "Tên tập phim quá dài (chỉ được <=100 ký tự)";
                }else{
                    $co_trung_ten_tap = false;
                    if($is_update){
                        if($this->TapPhimModel->kiemTraTenTapPhimDaTonTaiVaKhacMaTapPhim($valid_data['ma_phim'], $post_data['ma-tap-phim'], $post_data['ten-tap-phim'])){
                            $errors['ten_tap_phim'] = "Tên tập phim mới trùng với số tập phim đã có";
                            $co_trung_ten_tap = true;
                        }
                    }else{
                        if($this->TapPhimModel->kiemTraTenTapPhimDaTonTai($valid_data['ma_phim'], $post_data['ten-tap-phim'])){
                            $errors['ten_tap_phim'] = "Tên tập phim đã tồn tại";
                            $co_trung_ten_tap = true;
                        }
                    }
                    if(!$co_trung_ten_tap){
                        $valid_data['ten_tap_phim'] = $post_data['ten-tap-phim'];
                    } 
                }
            }

            // Kiểm tra video 
            $allowed_video_type = ['video/mp4', 'video/webm', 'video/quicktime'];
            if($is_update){
                if(isset($post_file['video-tap-phim']) && $post_file['video-tap-phim']['error'] === UPLOAD_ERR_OK){
                    if(!in_array($post_file['video-tap-phim']['type'], $allowed_video_type)){
                        $errors['video_tap_phim'] = "Định dạng Video tập phim không hợp lệ (yêu cầu .mp4, .webm hoặc .mov)";
                    }elseif($post_file['video-tap-phim']['size'] > 50 * 1024 * 1024){
                        $errors['video_tap_phim'] = "Kích thước Video tập phim tải lên quá lớn (tối đa 50MB)";
                    }else{
                        $validData['video_tap_phim'] = true;
                    }
                }
            }else{
                if(!isset($post_file['video-tap-phim']) || $post_file['video-tap-phim']['error'] !== UPLOAD_ERR_OK){
                    $errors['video_tap_phim'] = "Chưa nhận được dữ liệu về Video tập phim";
                }elseif(!in_array($post_file['video-tap-phim']['type'], $allowed_video_type)){
                    $errors['video_tap_phim'] = "Định dạng Video tập phim không hợp lệ (yêu cầu .mp4, .webm hoặc .mov)";
                }elseif($post_file['video-tap-phim']['size'] > 50 * 1024 * 1024){
                    $errors['video_tap_phim'] = "Kích thước Video tập phim tải lên quá lớn (tối đa 50MB)";
                }else{
                    $validData['video_tap_phim'] = true;
                }
            }

            // Kiểm tra chế độ hiển thị
            $hien_thi_hop_le = [0,1];
            if(!isset($post_data['che-do-hien-thi'])){
                $errors['che_do_hien_thi'] = "Chưa nhận được dữ liệu về chế độ hiển thị phim";
            }elseif(in_array($post_data['che-do-hien-thi'], $hien_thi_hop_le) == false){
                $errors['che_do_hien_thi'] = "Chế độ hiển thị phim có giá trị không hợp lệ";
            }else{
                $valid_data['che_do_hien_thi'] = $post_data['che-do-hien-thi'];
            }
            return ["errors"=>$errors, "valid_data"=>$valid_data];
        }
        public function suatapphim(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            $response['postData'] = $_POST;
            $response['postFile'] = $_FILES;
            $validator = $this->validateTapPhim($_POST, $_FILES, true);
            $response['errors'] = $validator['errors'];
            $response['valid_data'] = $validator['valid_data'];
             if(!empty($validator['errors'])){
                $response['message'] = "Dữ liệu không hợp lệ, vui lòng kiểm tra lại!";
            }else{
                $valid_data = $validator['valid_data'];
                $dataToUpdate['Sotapphim'] = $valid_data['so_tap_phim'];
                $dataToUpdate['Tentapphim'] = $valid_data['ten_tap_phim'];
                $dataToUpdate['Chedohienthi'] = $valid_data['che_do_hien_thi'];
                if(isset($_FILES['video-tap-phim']) && $_FILES['video-tap-phim']['error'] === UPLOAD_ERR_OK){ // nếu upload video khác
                    $upload_video_result = CloudinaryHelper::uploadResource($_FILES['video-tap-phim']['tmp_name'], "video");
                    if($upload_video_result['status'] == true){
                        $dataToUpdate["video_public_id"] = $upload_video_result['public_id']; //public_id mới
                    }
                    $old_public_id = $this->TapPhimModel->layVideoPublicID($valid_data['ma_tap_phim']);
                    if(!empty($old_public_id)){
                        CloudinaryHelper::deleteResource($old_public_id, "video"); //xóa tài nguyên cũ (nếu có) theo public_id cũ
                    }
                }
                if($this->TapPhimModel->capNhatTapPhim($dataToUpdate, $valid_data['ma_tap_phim'])){
                    $response['status'] = true;
                    $response['message'] = "Cập nhật tập phim thành công!";
                }
            }
            echo json_encode($response);
        }
        public function xoatapphim($ma_tap_phim){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            if($this->TapPhimModel->layTapPhimTheoMa($ma_tap_phim)){
                // xóa báo lỗi
                $this->BaoLoiModel->xoaBaoLoiTheoMaTapPhim($ma_tap_phim);
                // xóa lịch sử xen
                $this->LichSuXemModel->xoaLichSuXemTheoMaTapPhim($ma_tap_phim);
                $video_public_id = $this->TapPhimModel->layVideoPublicID($ma_tap_phim);
                // xóa tài nguyên trên cloudinary 
                if(!empty($video_public_id)){
                    CloudinaryHelper::deleteResource($video_public_id, "video"); //xóa tài nguyên (nếu có) theo public_id
                }
                // xóa tập phim
                $this->TapPhimModel->xoaTapPhim($ma_tap_phim);
                $response['status'] = true;
                $response['message'] = "Đã xóa tập phim thành công!";
            }else{
                $response['message'] = "Không tìm thấy tập phim có mã " . $ma_tap_phim;
            }
            echo json_encode($response);
        }
    }