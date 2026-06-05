<?php
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file nếu cần dùng phương thức helper tạo URL này
    class TapPhim extends Controller{
        private $PhimModel;
        private $TapPhimModel;
        private $ChiTietTheLoaiModel;
        private $data = [];
        public function __construct()
        {
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->TapPhimModel = $this->model("admin","TapPhimModel");
            $this->ChiTietTheLoaiModel = $this->model("admin","ChiTietTheLoaiModel");
        }
        public function chitiettap($ma_phim){
            $this->data['content'] = "tapphim/index";
            $this->data['title'] = "Quản lý tập phim";
            // $this->data['custom_css'][] = 'pagination';
            // $this->data['custom_js'][] = 'pagination';
            $this->data['css_cdn'][] = "https://cdn.plyr.io/3.8.4/plyr.css";
            $this->data['js_cdn'][] = "https://cdn.plyr.io/3.8.4/plyr.js";
            $this->data['custom_css'][] = 'tapphim';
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
            $so_ban_ghi_moi_trang = 2;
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
    }