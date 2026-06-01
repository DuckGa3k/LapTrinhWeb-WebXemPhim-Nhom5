<?php

class DangNhapController extends Controller
{
    private $data = [];

    public function index()
    {
        $this->data['content'] = 'dangnhap/index';
        $this->data['title'] = 'Đăng nhập';
        $this->data['sub_content'] = []; 
        $this->render('layouts/auth_layout', $this->data);
    }
}
