<?php
    class DanhGia extends Controller{
        private $DanhGiaModel;
        private $data = [];
        public function __construct()
        {
            $this->DanhGiaModel = $this->model("admin","DanhGiaModel");
        }
        public function index(){
            $this->data['content'] = "danhgia/index";
            $this->data['title'] = "Đánh giá phim";
            $this->render("layouts/admin_layout", $this->data);
        }
    }