<?php
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file nếu cần dùng phương thức helper tạo URL này
    class Phim extends Controller{
        private $PhimModel;
        private $QuocGiaModel;
        private $TheLoaiModel;
        private $TapPhimModel;
        private $ChiTietTheLoaiModel;
        private $admin_id = null;
        private $data = [];
        public function __construct()
        {
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->QuocGiaModel = $this->model("admin","QuocGiaModel");
            $this->TheLoaiModel = $this->model("admin","TheLoaiModel");
            $this->TapPhimModel = $this->model("admin","TapPhimModel");
            $this->ChiTietTheLoaiModel = $this->model("admin","ChiTietTheLoaiModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            // echo '<pre>'; print_r($this->ChiTietTheLoaiModel); echo '</pre>';
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "phim/index";
            $this->data['title'] = "Quản lý phim";
            $this->data['custom_css'][] = "phim";
            $this->data['custom_js'][] = 'phim';
            $this->data['custom_css'][] = 'pagination';
            $this->data['custom_js'][] = 'pagination';
            $search_conditions = [];
            if(isset($_GET['ma-phim'])){
                if(!empty($_GET['ma-phim']))
                    array_push($search_conditions, ['p.Maphim',"=",htmlspecialchars(trim($_GET['ma-phim']))]);
            }
            if(isset($_GET['ten-phim'])){
                if(!empty($_GET['ten-phim']))
                    array_push($search_conditions, ['p.Tenphim',"LIKE",htmlspecialchars(trim($_GET['ten-phim']))]);
            }
            if(isset($_GET['quoc-gia'])){
                if(!empty($_GET['quoc-gia'])){
                    $cac_quoc_gia = $_GET['quoc-gia'];
                    array_push($search_conditions, ['p.Maquocgia',"IN",$cac_quoc_gia]);
                }
            }
            if(isset($_GET['the-loai'])){
                if(!empty($_GET['the-loai'])){
                    $cac_the_loai = $_GET['the-loai'];
                    array_push($search_conditions, ['cttl.Matheloai',"IN",$cac_the_loai]);
                }
            }
            if(isset($_GET['dang-phim'])){
                if($_GET['dang-phim'] !== "")
                    array_push($search_conditions, ['p.Dangphim',"=",($_GET['dang-phim'])]);
            }
            if(isset($_GET['trang-thai'])){
                if($_GET['trang-thai'] !== "")
                    array_push($search_conditions, ['p.Trangthai',"=",($_GET['trang-thai'])]);
            }
            if(isset($_GET['che-do-hien-thi'])){
                if($_GET['che-do-hien-thi'] !== "")
                    array_push($search_conditions, ['p.Chedohienthi',"=",($_GET['che-do-hien-thi'])]);
            }
            $sort_by = "Maphim DESC";
            if(isset($_GET['sort-by'])){
                if(!empty($_GET['sort-by'])){
                    $mang_ket_qua = explode("-", $_GET['sort-by']);
                    $sort_by = $mang_ket_qua['0'] . " " . $mang_ket_qua['1'];
                }
            }
            // print_r($search_conditions);
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 5;
            $so_phim = $this->PhimModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_phim/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsPhim = $this->PhimModel->layDSPhim($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions, $sort_by);
            }else{
                $dsPhim = $this->PhimModel->layDSPhim($so_ban_ghi_moi_trang, 1, $search_conditions, $sort_by);
            }
            foreach($dsPhim as &$phim){
                // $data = [];
                if($phim['Dangphim'] == 0){
                    $phim['Dangphim'] = "Phim lẻ";
                }else{
                    $phim['Dangphim'] = "Phim bộ";
                }
                $phim['Theloai'] = $this->ChiTietTheLoaiModel->layTheLoaiTheoMaPhim($phim['Maphim']);
                $phim['Sotaphienco'] = $this->TapPhimModel->layTongSoTapPhimTheoMaPhim($phim['Maphim']);
                $phim['Tapphim'] = $this->TapPhimModel->layDSTapPhimTheoMaPhim($phim['Maphim']);
                // foreach($phim['Tapphim'] as &$TapPhim){
                //     $TapPhim['video_public_id'] = CloudinaryHelper::getVideoUrl($TapPhim['video_public_id']);
                // }
                $phim['thumbnail_link'] = CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']);
                $phim['poster_link'] = CloudinaryHelper::getImageUrl($phim['poster_public_id']);
                $phim['trailer_link'] = CloudinaryHelper::getVideoUrl($phim['trailer_public_id']);
                // echo '<pre>'; print_r($phim); echo '</pre>';
                // echo "<a href='{$phim['thumbnail_public_id']}'>Thumbnail</a><br>";
                // echo "<a href='{$phim['poster_public_id']}'>Poster</a><br>";
                // echo "<a href='{$phim['trailer_public_id']}'>Trailer</a><br>";
            }
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }

            $this->data['sub_content']['so_phim'] = $so_phim;
            $this->data['sub_content']['dsPhim'] = $dsPhim;
            $this->data['sub_content']['dsQuocGia'] = $this->QuocGiaModel->layToanBoQuocGia();
            $this->data['sub_content']['dsTheLoai'] = $this->TheLoaiModel->layToanBoTheLoai();
            $this->render("layouts/admin_layout", $this->data);
        }
        public function themphim(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "phim/them";
            $this->data['title'] = "Thêm phim";
            $this->data['custom_css'][] = "themphim";
            $this->data['custom_js'][] = 'themphim';
            $this->data['sub_content']['dsQuocGia'] = $this->QuocGiaModel->layToanBoQuocGia();
            $this->data['sub_content']['dsTheLoai'] = $this->TheLoaiModel->layToanBoTheLoai();

            $this->render("layouts/admin_layout", $this->data);
        }
        public function postThemPhim(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            $response['postData'] = $_POST;
            $response['postFiles'] = $_FILES;
            $validator = $this->validatePhim($_POST, $_FILES, false);
            $response['errors'] = $validator['errors'];
            $response['valid_data'] = $validator['valid_data'];
            
            if(!empty($validator['errors'])){
                $response['message'] = "Dữ liệu không hợp lệ, vui lòng kiểm tra lại!";
            }else{
                $valid_data = $validator['valid_data'];
                // thêm thông tin phim
                $result = $this->PhimModel->themPhim($valid_data);
                if($result['success']){
                    $ma_phim = $result['ma_phim'];
                    // thêm chi tiết thể loại phim
                    foreach($valid_data['the_loai'] as $ma_the_loai){
                        $this->ChiTietTheLoaiModel->themChiTietTheLoai($ma_phim, $ma_the_loai);
                    }
                    $upload_poster_result = CloudinaryHelper::uploadResource($_FILES['poster-phim']['tmp_name'], "image");
                    $upload_thumbnail_result = CloudinaryHelper::uploadResource($_FILES['thumbnail-phim']['tmp_name'], "image");
                    if($upload_poster_result['status'] == true && $upload_thumbnail_result['status'] == true){
                        $this->PhimModel->capNhatPhim(
                            ["thumbnail_public_id"=>$upload_thumbnail_result['public_id'],
                            "poster_public_id"=>$upload_poster_result['public_id']],
                         $ma_phim);
                    }
                    if(isset($_FILES['trailer-phim']) && $_FILES['trailer-phim']['error'] === UPLOAD_ERR_OK){
                        $upload_trailer_result = CloudinaryHelper::uploadResource($_FILES['trailer-phim']['tmp_name'], "video");
                        if($upload_trailer_result['status'] == true){
                            $this->PhimModel->capNhatPhim(["trailer_public_id"=>$upload_trailer_result['public_id']], $ma_phim);
                        }
                    }
                    $response['message'] = "Tạo phim mới thành công!";
                    $response['status'] = true;

                }else{
                    $response['message'] = "Có lỗi xảy ra khi lưu phim!";
                }
                
            }

            echo json_encode($response);
        }   
        private function validatePhim($post_data, $post_file, $is_update){
            $errors = [];
            $valid_data = [];

            if($is_update){
                if(!isset($post_data['ma-phim'])){
                    $errors['ma_phim'] = "Chưa nhận được dữ liệu về mã phim";
                }elseif($this->PhimModel->layPhimTheoMa($post_data['ma-phim']) === false){
                    $errors['ma_phim'] = "Không tìm thấy phim có mã " . $post_data['ma-phim'] . ", có thể nó đã bị xóa hoặc dữ liệu gửi lên không chính xác!";
                }else{
                    $valid_data['ma_phim'] = $post_data['ma-phim'];
                }
            }

            if(!isset($post_data['ten-phim'])){
                $errors['ten_phim'] = "Chưa nhận được dữ liệu về tên phim";
            }elseif(empty(trim($post_data['ten-phim']))){
                $errors['ten_phim'] = "Tên phim không được để trống";
            }elseif(mb_strlen($post_data['ten-phim']) > 250){ 
                $errors['ten_phim'] = "Tên phim quá dài (chỉ được <=250 ký tự)";
            }else{
                $co_trung_ten = false;
                if($is_update){
                    if($this->PhimModel->kiemTraTenPhimDaTonTaiVaKhacMaPhim($post_data['ma-phim'], $post_data['ten-phim'])){
                        $errors['ten_phim'] = "Tên phim mới trùng với tên phim đã có";
                        $co_trung_ten = true;
                    }
                }else{
                    if($this->PhimModel->kiemTraTenPhimDaTonTai($post_data['ten-phim'])){
                        $errors['ten_phim'] = "Tên phim đã tồn tại";
                        $co_trung_ten = true;
                    }
                }
                if(!$co_trung_ten){
                    $valid_data['ten_phim'] = $post_data['ten-phim'];
                } 
            }

            // Kiểm tra tên khác
            if(isset($post_data['ten-khac'])){
                if(mb_strlen($post_data['ten-khac']) > 300){ 
                $errors['ten_khac'] = "Tên khác của phim quá dài (chỉ được <=300 ký tự)";
                }else{
                    $valid_data['ten_khac'] = $post_data['ten-khac'];
                }
            }
            
            // Kiểm tra giới thiệu
            if(isset($post_data['gioi-thieu'])){
                if(mb_strlen($post_data['gioi-thieu']) > 2000){ 
                    $errors['gioi_thieu'] = "Giới thiệu phim quá dài (chỉ được <=2000 ký tự)";
                }else{
                    $valid_data['gioi_thieu'] = $post_data['gioi-thieu'];
                }
            }
           
            // Kiểm tra quốc gia
            if(!isset($post_data['quoc-gia'])){
                $errors['quoc_gia'] = "Chưa nhận được dữ liệu về quốc gia";
            }elseif($this->QuocGiaModel->layQuocGiaTheoMa($post_data['quoc-gia']) === false){
                $errors['quoc_gia'] = "Không tìm thấy quốc gia có mã " . $post_data['quoc-gia'];
            }else{
                $valid_data['quoc_gia'] = $post_data['quoc-gia'];
            }

            // Kiểm tra năm sản xuất
            if(isset($post_data['nam-san-xuat'])){
                if(!filter_var($post_data['nam-san-xuat'], FILTER_VALIDATE_INT)){ 
                    $errors['nam_san_xuat'] = "Năm sản xuất không hợp lệ (phải là số nguyên)";
                }elseif(filter_var($post_data['nam-san-xuat']) < 1800 || filter_var($post_data['nam-san-xuat'] > 2100)){
                    $errors['nam_san_xuat'] = "Năm sản xuất phải từ năm 1800 - 2100";
                }else{
                    $valid_data['nam_san_xuat'] = $post_data['nam-san-xuat'];
                }
            }

            // Kiểm tra thời lượng
            if(isset($post_data['thoi-luong'])){
                if(!filter_var($post_data['thoi-luong'], FILTER_VALIDATE_INT)){ 
                    $errors['thoi_luong'] = "Thời lượng phim/tập phim không hợp lệ (phải là số nguyên)";
                }elseif(filter_var($post_data['thoi-luong']) <= 0){
                    $errors['thoi_luong'] = "Thời lượng phim/tập phim phải lớn hơn 0";
                }else{
                    $valid_data['thoi_luong'] = $post_data['thoi-luong'];
                }
            }

            // Kiểm tra thể loại phim
            if(!isset($post_data['the-loai'])){
                $errors['the_loai'] = "Chưa nhận được dữ liệu về thể loại phim";
            }elseif(empty($post_data['the-loai'])){
                $errors['the_loai'] = "Cần chọn ít nhất một thể loại cho phim";
            }elseif(!is_array($post_data['the-loai'])){
                $errors['the_loai'] = "Dữ liệu thể loại không hợp lệ (phải là dạng mảng)";   
            }else{
                $ko_thay_the_loai = false;
                foreach($post_data['the-loai'] as $ma_the_loai){
                    if($this->TheLoaiModel->layTheLoaiTheoMa($ma_the_loai) === false){
                        $errors['the_loai'] = "Không tìm thấy thể loại có mã " . $ma_the_loai;
                        $ko_thay_the_loai = true;
                        break;
                    }
                }
                if($ko_thay_the_loai == false){
                    $valid_data['the_loai'] = $post_data['the-loai'];
                }
            }

            // Kiểm tra dạng phim
            $dang_phim_hop_le = [0,1];
            if(!isset($post_data['dang-phim'])){
                $errors['dang_phim'] = "Chưa nhận được dữ liệu về dạng phim";
            }elseif(in_array($post_data['dang-phim'], $dang_phim_hop_le) == false){
                $errors['dang_phim'] = "Dạng phim có giá trị không hợp lệ";
            }else{
                $valid_data['dang_phim'] = $post_data['dang-phim'];
            }

            // Kiểm tra số tập dự kiến
            if(isset($post_data['so-tap-du-kien'])){
                if(!filter_var($post_data['so-tap-du-kien'], FILTER_VALIDATE_INT)){ 
                    $errors['so_tap_du_kien'] = "Số tập dự kiến không hợp lệ (phải là số nguyên)";
                }elseif(filter_var($post_data['so-tap-du-kien']) <= 0){
                    $errors['so_tap_du_kien'] = "Số tập dự kiến phải lớn hơn 0";
                }else{
                    $valid_data['so_tap_du_kien'] = $post_data['so-tap-du-kien'];
                }
            }

            // Kiểm tra trạng thái
            $trang_thai_hop_le = [0,1];
            if(!isset($post_data['trang-thai'])){
                $errors['trang_thai'] = "Chưa nhận được dữ liệu về trạng thái phim";
            }elseif(in_array($post_data['trang-thai'], $trang_thai_hop_le) == false){
                $errors['trang_thai'] = "Dạng phim có giá trị không hợp lệ";
            }else{
                $valid_data['trang_thai'] = $post_data['trang-thai'];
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

            // Kiểm tra điểm IMDb
            if(isset($post_data['diem-imdb'])){
                if(!filter_var($post_data['diem-imdb'], FILTER_VALIDATE_FLOAT)){ 
                    $errors['diem_imdb'] = "Điểm IMDb không hợp lệ (phải là số)";
                }elseif(filter_var($post_data['diem-imdb']) < 1 || filter_var($post_data['diem-imdb'] > 10)){
                    $errors['diem_imdb'] = "Điểm IMDb phải có giá trị từ 1 đến 10";
                }else{
                    $valid_data['diem_imdb'] = $post_data['diem-imdb'];
                }
            }

            // Kiểm tra poster
            $allowed_image_type = ['image/jpeg', 'image/png'];
            if($is_update){
                // Khi update, nếu người dùng đổi ảnh khác thì $_FILES sẽ có giá trị mới thì ta mới thay ảnh cũ, ko thì để nguyên 
                // validate tương tự khi thêm phim
                if(isset($post_file['poster-phim']) && $post_file['poster-phim']['error'] === UPLOAD_ERR_OK){
                    if(!in_array($post_file['poster-phim']['type'], $allowed_image_type)){
                        $errors['poster_phim'] = "Định dạng Poster không hợp lệ (yêu cầu .png hoặc .jpeg)";
                    }elseif($post_file['poster-phim']['size'] > 5 * 1024 * 1024){
                        $errors['poster_phim'] = "Kích thước Poster tải lên quá lớn (tối đa 5MB)";
                    }else{
                        $validData['poster_phim'] = true;
                    }
                }
            }else{
                if(!isset($post_file['poster-phim']) || $post_file['poster-phim']['error'] !== UPLOAD_ERR_OK){
                    $errors['poster_phim'] = "Chưa nhận được dữ liệu về Poster phim";
                }elseif(!in_array($post_file['poster-phim']['type'], $allowed_image_type)){
                    $errors['poster_phim'] = "Định dạng Poster không hợp lệ (yêu cầu .png hoặc .jpeg)";
                }elseif($post_file['poster-phim']['size'] > 5 * 1024 * 1024){
                    $errors['poster_phim'] = "Kích thước Poster tải lên quá lớn (tối đa 5MB)";
                }else{
                    $validData['poster_phim'] = true;
                }
            }
            
            // Kiểm tra thumbnail
            if($is_update){
                if(isset($post_file['thumbnail-phim']) && $post_file['thumbnail-phim']['error'] === UPLOAD_ERR_OK){
                    if(!in_array($post_file['thumbnail-phim']['type'], $allowed_image_type)){
                        $errors['thumbnail_phim'] = "Định dạng Thumbnail không hợp lệ (yêu cầu .png hoặc .jpeg)";
                    }elseif($post_file['thumbnail-phim']['size'] > 5 * 1024 * 1024){
                        $errors['thumbnail_phim'] = "Kích thước Thumbnail tải lên quá lớn (tối đa 5MB)";
                    }else{
                        $validData['thumbnail_phim'] = true;
                    }
                }
            }else{
                if(!isset($post_file['thumbnail-phim']) || $post_file['thumbnail-phim']['error'] !== UPLOAD_ERR_OK){
                    $errors['thumbnail_phim'] = "Chưa nhận được dữ liệu về Thumbnail phim";
                }elseif(!in_array($post_file['thumbnail-phim']['type'], $allowed_image_type)){
                    $errors['thumbnail_phim'] = "Định dạng Thumbnail không hợp lệ (yêu cầu .png hoặc .jpeg)";
                }elseif($post_file['thumbnail-phim']['size'] > 5 * 1024 * 1024){
                    $errors['thumbnail_phim'] = "Kích thước Thumbnail tải lên quá lớn (tối đa 5MB)";
                }else{
                    $validData['thumbnail_phim'] = true;
                }
            }
                

            // Kiểm tra trailer (có thể tải lên hoặc ko)
            $allowed_video_type = ['video/mp4', 'video/webm', 'video/quicktime'];
            if(isset($post_file['trailer-phim']) && $post_file['trailer-phim']['error'] === UPLOAD_ERR_OK){
                if(!in_array($post_file['trailer-phim']['type'], $allowed_video_type)){
                    $errors['trailer_phim'] = "Định dạng Trailer không hợp lệ (yêu cầu .mp4, .webm hoặc .mov)";
                }elseif($post_file['trailer-phim']['size'] > 50 * 1024 * 1024){
                    $errors['trailer_phim'] = "Kích thước Trailer tải lên quá lớn (tối đa 50MB)";
                }else{
                    $validData['trailer_phim'] = true;
                }
            }
            return ["errors"=>$errors, "valid_data"=>$valid_data];
        }
        public function suaphim($ma_phim){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "phim/sua";
            $this->data['title'] = "Sửa phim";
            $this->data['custom_css'][] = "suaphim";
            $this->data['custom_js'][] = 'suaphim';
            $this->data['sub_content']['dsQuocGia'] = $this->QuocGiaModel->layToanBoQuocGia();
            $this->data['sub_content']['dsTheLoai'] = $this->TheLoaiModel->layToanBoTheLoai();
            $this->data['sub_content']['ma_phim'] = $ma_phim;
            $this->data['sub_content']['cac_the_loai_phim'] = $this->ChiTietTheLoaiModel->layTheLoaiTheoMaPhim($ma_phim);
            $this->data['sub_content']['thong_tin_phim'] = $this->PhimModel->layPhimTheoMa($ma_phim);
            $this->render("layouts/admin_layout", $this->data);
        }
        public function postSuaPhim(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['status'] = false;
            $response['postData'] = $_POST;
            $response['postFiles'] = $_FILES;
            $validator = $this->validatePhim($_POST, $_FILES, true);
            $response['errors'] = $validator['errors'];
            $response['valid_data'] = $validator['valid_data'];
            if(!empty($validator['errors'])){
                $response['message'] = "Có lỗi xảy ra khi lưu phim!";
                
            }else{
                $valid_data = $validator['valid_data'];
                $dataToUpdate['Maphim'] = $valid_data['ma_phim'];
                $dataToUpdate['Tenphim'] = $valid_data['ten_phim'];
                $dataToUpdate['Tenkhac'] = $valid_data['ten_khac'];
                $dataToUpdate['Gioithieu'] = $valid_data['gioi_thieu'];
                $dataToUpdate['Namsanxuat'] = $valid_data['nam_san_xuat'];
                $dataToUpdate['Thoiluong'] = $valid_data['thoi_luong'];
                $dataToUpdate['Dangphim'] = $valid_data['dang_phim'];
                $dataToUpdate['Sotapdukien'] = $valid_data['so_tap_du_kien'];
                $dataToUpdate['Trangthai'] = $valid_data['trang_thai'];
                $dataToUpdate['Chedohienthi'] = $valid_data['che_do_hien_thi'];
                $dataToUpdate['IMDb'] = $valid_data['diem_imdb'];
                $dataToUpdate['Maquocgia'] = $valid_data['quoc_gia'];
                $old_public_id = $this->PhimModel->layPublicIDCacTaiNguyenTheoPhim($dataToUpdate['Maphim']);
                // nếu có tải tài nguyên mới lên thì thêm mới và xóa cái cũ (cả tài nguyên trên cloudinary)
                if(isset($_FILES['poster-phim']) && $_FILES['poster-phim']['error'] === UPLOAD_ERR_OK){
                    $upload_poster_result = CloudinaryHelper::uploadResource($_FILES['poster-phim']['tmp_name'], "image");
                    if($upload_poster_result['status'] == true){
                        $dataToUpdate["poster_public_id"] = $upload_poster_result['public_id']; //public_id mới
                    }
                    if(!empty($old_public_id['poster_public_id'])){
                        CloudinaryHelper::deleteResource($old_public_id['poster_public_id'], "image"); //xóa tài nguyên cũ (nếu có) theo public_id cũ
                    }
                }       
                if(isset($_FILES['thumbnail-phim']) && $_FILES['thumbnail-phim']['error'] === UPLOAD_ERR_OK){
                    $upload_thumbnail_result = CloudinaryHelper::uploadResource($_FILES['thumbnail-phim']['tmp_name'], "image");
                    if($upload_thumbnail_result['status'] == true){
                        $dataToUpdate["thumbnail_public_id"] = $upload_thumbnail_result['public_id']; //public_id mới
                    }
                    if(!empty($old_public_id['thumbnail_public_id'])){
                        CloudinaryHelper::deleteResource($old_public_id['thumbnail_public_id'], "image"); //xóa tài nguyên cũ (nếu có) theo public_id cũ
                    }
                }
                if(isset($_FILES['trailer-phim']) && $_FILES['trailer-phim']['error'] === UPLOAD_ERR_OK){
                    $upload_trailer_result = CloudinaryHelper::uploadResource($_FILES['trailer-phim']['tmp_name'], "video");
                    if($upload_trailer_result == true){
                        $dataToUpdate["trailer_public_id"] = $upload_trailer_result['public_id']; //public_id mới
                    }
                    if(!empty($old_public_id['trailer_public_id'])){
                        CloudinaryHelper::deleteResource($old_public_id['trailer_public_id'], "video"); //xóa tài nguyên cũ theo (nếu có) public_id cũ
                    }
                }
                $response['dataToUpdate'] = $dataToUpdate;
                
                if($this->PhimModel->capNhatPhim($dataToUpdate, $dataToUpdate['Maphim'])){
                    // xóa chi tiết thể loại cũ và thêm chi tiết thể loại mới
                    $this->ChiTietTheLoaiModel->xoaChiTietTheLoaiTheoMaPhim($dataToUpdate['Maphim']);
                    foreach($valid_data['the_loai'] as $ma_the_loai){
                        $this->ChiTietTheLoaiModel->themChiTietTheLoai($dataToUpdate['Maphim'], $ma_the_loai);
                    }
                    $response['status'] = true;
                    $response['message'] = "Đã lưu thay đổi về phim!";
                }
            }
            echo json_encode($response);
        }
        public function kiemTraTaiNguyenPhim($ma_phim){
            // kiểm tra phim có tồn tại
            // lấy public id 
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $response['true'] = false;
            $public_id_phim = $this->PhimModel->layPublicIDCacTaiNguyenTheoPhim($ma_phim);
            if($public_id_phim === false){
                $response['message'] = "Không tìm thấy phim có mã " . $ma_phim;
                echo json_encode($response);
                exit;
            }
            // lấy public id các tập phim
            $cac_tap_phim = $this->TapPhimModel->layDSTapPhimTheoMaPhim($ma_phim);
            $public_id_tap_phim = [];
            foreach($cac_tap_phim as $tap_phim){
                if(!empty($tap_phim['Tentapphim'])){
                    $public_id_tap_phim[$tap_phim['Tentapphim']] = $tap_phim['video_public_id'];
                }else{
                    $public_id_tap_phim[$tap_phim['Sotapphim']] = $tap_phim['video_public_id'];
                }
        
            }
            // $response['public_id_phim'] = $public_id_phim;
            // $response['public_id_tap_phim'] = $public_id_tap_phim;
            // tạo url từ public id đó và kiểm tra
            // kiểm tra poster
            $response['check_result'] = [];
            $poster_url = CloudinaryHelper::getImageUrl($public_id_phim['poster_public_id']);
            $is_poster_ok = CloudinaryHelper::checkUrlAvailability($poster_url);
            $response['check_result'][] = [
                "name"=>"Poster",
                "status"=>$is_poster_ok?"Link OK":"Link lỗi",
                "action"=>$is_poster_ok?"":(_WEB_ROOT . "/admin/sua-phim/{$ma_phim}") 
            ];
            $thumbnail_url = CloudinaryHelper::getImageUrl($public_id_phim['thumbnail_public_id']);
            $is_thumbnail_ok = CloudinaryHelper::checkUrlAvailability($thumbnail_url);
            $response['check_result'][] = [
                "name"=>"Thumbnail",
                "status"=>$is_thumbnail_ok?"Link OK":"Link lỗi",
                "action"=>$is_thumbnail_ok?"":"admin/sua-phim/{$ma_phim}" 
            ];
            if(!empty($public_id_phim['trailer_public_id'])){
                $trailer_url = CloudinaryHelper::getVideoUrl($public_id_phim['trailer_public_id']);
                $is_trailer_ok = CloudinaryHelper::checkUrlAvailability($trailer_url);
                $response['check_result'][] = [
                    "name"=>"Trailer",
                    "status"=>$is_trailer_ok?"Link OK":"Link lỗi",
                    "action"=>$is_trailer_ok?"":"admin/sua-phim/{$ma_phim}" 
                ];
            }
            foreach($public_id_tap_phim as $ten_tap=>$public_id){
                $url = CloudinaryHelper::getVideoUrl($public_id);
                $is_url_ok = CloudinaryHelper::checkUrlAvailability($url);
                $response['check_result'][] = [
                    "name"=>"Tên tập/Số tập: " . $ten_tap,
                    "status"=>$is_url_ok?"Link OK":"Link lỗi",
                    "action"=>$is_url_ok?"":"admin/quan-ly-tap-phim/{$ma_phim}" 
                ];
            }
            // gọi phương thức kiểm tra
            echo json_encode($response);

        }
    }