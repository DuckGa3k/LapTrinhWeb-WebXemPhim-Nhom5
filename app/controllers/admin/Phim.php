<?php
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file nếu cần dùng phương thức helper tạo URL này
    class Phim extends Controller{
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
        public function index(){
            // echo '<pre>'; print_r($this->ChiTietTheLoaiModel); echo '</pre>';
            $dsPhim = $this->PhimModel->layDSPhim();
            foreach($dsPhim as $Phim){
                // $data = [];
                if($Phim['Dangphim'] == 0){
                    $Phim['Dangphim'] = "Phim lẻ";
                }else{
                    $Phim['Dangphim'] = "Phim bộ";
                }
                if($Phim['Trangthai'] == 0){
                    $Phim['Trangthai'] = "Chưa hoàn thành";
                }else{
                    $Phim['Trangthai'] = "Đã hoàn thành";
                }
                if($Phim['Chedohienthi'] == 0){
                    $Phim['Chedohienthi'] = "Ẩn";
                }else{
                    $Phim['Chedohienthi'] = "Hiện";
                }
                $Phim['Theloai'] = $this->ChiTietTheLoaiModel->layTheLoaiTheoMaPhim($Phim['Maphim']);
                $Phim['Tapphim'] = $this->TapPhimModel->layDSTapPhimTheoMaPhim($Phim['Maphim']);
                foreach($Phim['Tapphim'] as &$TapPhim){
                    $TapPhim['video_public_id'] = CloudinaryHelper::getVideoUrl($TapPhim['video_public_id']);
                }
                $Phim['thumbnail_public_id'] = CloudinaryHelper::getImageUrl($Phim['thumbnail_public_id']);
                $Phim['poster_public_id'] = CloudinaryHelper::getImageUrl($Phim['poster_public_id']);
                $Phim['trailer_public_id'] = CloudinaryHelper::getVideoUrl($Phim['trailer_public_id']);
                // echo '<pre>'; print_r($Phim); echo '</pre>';
                // echo "<a href='{$Phim['thumbnail_public_id']}'>Thumbnail</a><br>";
                // echo "<a href='{$Phim['poster_public_id']}'>Poster</a><br>";
                // echo "<a href='{$Phim['trailer_public_id']}'>Trailer</a><br>";
                $this->data['content'] = "phim/index";
                $this->data['title'] = "Quản lý phim";
                $this->data['sub_content']['dsPhim'] = $dsPhim;
                $this->render("layouts/admin_layout", $this->data);
            }
        }
    }