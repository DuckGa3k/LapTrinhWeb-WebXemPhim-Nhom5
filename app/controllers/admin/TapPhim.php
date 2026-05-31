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
            $thong_tin_phim = $this->PhimModel->layPhimTheoMa($ma_phim);
            if($thong_tin_phim !== false){
                $thong_tin_phim['Sotaphienco'] = $this->TapPhimModel->layTongSoTapPhimTheoMaPhim($thong_tin_phim['Maphim']);
                $thong_tin_phim['Poster'] = CloudinaryHelper::getImageUrl($thong_tin_phim['poster_public_id']);
                $dsTapPhim = $this->TapPhimModel->layDSTapPhimTheoMaPhim($thong_tin_phim['Maphim']);
                foreach($dsTapPhim as $index=>&$tap_phim){
                    $dsTapPhim[$index]['VideoLink'] =  CloudinaryHelper::getVideoUrl($tap_phim['video_public_id']);
                }
                $this->data['sub_content']['dsTapPhim'] = $dsTapPhim;
            }
                
            $this->data['sub_content']['thong_tin_phim'] = $thong_tin_phim;
            
            $this->render("layouts/admin_layout", $this->data);
        }
    }