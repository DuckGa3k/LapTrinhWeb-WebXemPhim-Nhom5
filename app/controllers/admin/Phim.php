<?php
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file nếu cần dùng phương thức helper tạo URL này
    class Phim extends Controller{
        private $PhimModel;
        private $QuocGiaModel;
        private $TheLoaiModel;
        private $TapPhimModel;
        private $ChiTietTheLoaiModel;
        private $data = [];
        public function __construct()
        {
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->QuocGiaModel = $this->model("admin","QuocGiaModel");
            $this->TheLoaiModel = $this->model("admin","TheLoaiModel");
            $this->TapPhimModel = $this->model("admin","TapPhimModel");
            $this->ChiTietTheLoaiModel = $this->model("admin","ChiTietTheLoaiModel");
        }
        public function index(){
            // echo '<pre>'; print_r($this->ChiTietTheLoaiModel); echo '</pre>';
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
            $this->data['content'] = "phim/them";
            $this->data['title'] = "Thêm phim";
            $this->data['custom_css'][] = "themphim";
            $this->data['custom_js'][] = 'themphim';

            $this->render("layouts/admin_layout", $this->data);
        }
    }