<?php
    class NguoiDung extends Controller{
        private $NguoiDungModel;
        private $data = [];
        public function __construct()
        {
            $this->NguoiDungModel = $this->model("admin","NguoiDungModel");
        }
        public function index(){
            $this->data['content'] = "nguoidung/index";
            $this->data['title'] = "Quản lý người dùng";
            $this->render("layouts/admin_layout", $this->data);
        }
    }