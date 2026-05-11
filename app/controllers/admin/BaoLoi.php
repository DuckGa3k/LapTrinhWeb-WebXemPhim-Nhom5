<?php
    class BaoLoi extends Controller{
        private $BaoLoiModel;
        private $data = [];
        public function __construct()
        {
            $this->BaoLoiModel = $this->model("admin","BaoLoiModel");
        }
        public function index(){
            $this->data['content'] = "baoloi/index";
            $this->data['title'] = "Quản lý báo lỗi";
            $this->render("layouts/admin_layout", $this->data);
        }
    }