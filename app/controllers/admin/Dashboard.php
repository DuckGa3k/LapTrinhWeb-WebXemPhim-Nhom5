<?php
    class Dashboard extends Controller{
        private $data = [];
        public function __construct()
        {
        }
        public function index(){
            $this->data['content'] = "dashboard/index";
            $this->data['title'] = "Dashboard";
            $this->render("layouts/admin_layout", $this->data);
        }
    }