<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class ChiTietPhimController extends Controller
{
    private $ChiTietPhimModel;
    private $HeaderModel;
    private $data = [];

    public function __construct()
    {
        $this->ChiTietPhimModel = $this->model("web", "ChiTietPhimModel");
        $this->HeaderModel = $this->model("web", "HeaderModel");
    }
    public function index($maphim = 0)
    {
        $phim = $this->ChiTietPhimModel->layChiTietPhim($maphim);

        if (!$phim) {
            die("Phim không tồn tại");
        }

        $dsTapPhim = $this->ChiTietPhimModel->layDanhSachTapPhim($maphim);

        $dsTheLoai = $this->ChiTietPhimModel->layTheLoaiPhim($maphim);

        $phimDeXuat = $this->ChiTietPhimModel->layPhimDeXuat($maphim);

        $dsTatCaTheLoai = $this->HeaderModel->layTatCaTheLoai();

        $dsQuocGia = $this->HeaderModel->layTatCaQuocGia();

        $this->data['title'] = $phim['Tenphim'];

        $this->data['content'] = "chitietphim/index";

        $this->data['custom_css'][0] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_css'][] = "chitietphim";

        $this->data['custom_js'][] = "chitietphim";

        $this->data['custom_js'][1] = "header";

        $this->data['sub_content']['phim'] = $phim;

        $this->data['sub_content']['tapPhim'] = $dsTapPhim;

        $this->data['sub_content']['theLoai'] = $dsTheLoai;

        $this->data['sub_content']['phimDeXuat'] = $phimDeXuat;

        $this->data['sub_content']['dsTheLoai'] = $dsTatCaTheLoai;

        $this->data['sub_content']['dsQuocGia'] = $dsQuocGia;

        $this->render("layouts/client_layout", $this->data);
    }
}
