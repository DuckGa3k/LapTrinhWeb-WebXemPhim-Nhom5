<?php

class QuenMatKhauController extends Controller
{
    private $data = [];

    public function index()
    {
        $this->data['content'] = 'quenmatkhau/index';
        $this->data['title'] = 'Quên mật khẩu';
        $this->data['sub_content'] = [];
        $this->render('layouts/auth_layout', $this->data);
    }
}
