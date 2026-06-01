<?php
class TrangChu extends Controller
{
    private $data = [];

    public function __construct()
    {
        // có thể load model nếu cần
    }

    public function index()
    {
        $this->data['content'] = 'trangchu/index';
        $this->data['title'] = 'Trang chủ';
        
        // Load CSS và JS mặc định cho trang chủ
        $this->data['custom_css'] = ['header', 'footer'];
        $this->data['custom_js'] = ['header'];

        $this->render('layouts/client_layout', $this->data);
    }
}
