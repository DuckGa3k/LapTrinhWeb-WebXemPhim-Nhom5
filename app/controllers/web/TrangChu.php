<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class TrangChu extends Controller
{
    private $data = [];
    private $trangChuModel;

    public function __construct()
    {
        $this->trangChuModel = $this->model("web", "TrangChuModel");
    }

    public function index()
    {
        // Lấy danh sách 12 phim mới nhất
        $phims = $this->trangChuModel->layDanhSachPhim(12);

        // Chuyển đổi ID ảnh Cloudinary thành URL
        if (!empty($phims)) {
            foreach ($phims as &$phim) {
                $phim['thumbnail_url'] = CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']);
            }
        }

        $this->data['sub_content']['phims'] = $phims;
        $this->data['content'] = 'trangchu/index';
        $this->data['title'] = 'Trang chủ';
        
        // Load CSS và JS mặc định cho trang chủ
        $this->data['custom_css'] = ['header', 'footer'];
        $this->data['custom_js'] = ['header'];

        $this->render('layouts/client_layout', $this->data);
    }
}
