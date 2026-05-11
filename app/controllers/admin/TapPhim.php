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
        public function index(){
            $this->data['content'] = "tapphim/index";
            $this->data['title'] = "Quản lý tập phim";
            $this->render("layouts/admin_layout", $this->data);
        }
    }