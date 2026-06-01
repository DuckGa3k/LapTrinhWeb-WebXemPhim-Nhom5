<?php

class DangKyController extends Controller
{
    private $data = [];

    public function index()
    {
        $this->data['content'] = 'dangky/index';
        $this->data['title'] = 'Đăng ký';
        $this->data['sub_content'] = []; // Khởi tạo để tránh lỗi undefined variable trong layout
        $this->render('layouts/auth_layout', $this->data);
    }
}
