<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class TheLoaiController extends Controller
{
    private $TheLoaiModel;
    private $HeaderModel;

    private $data = [];

    public function __construct()
    {
        $this->TheLoaiModel = $this->model("web", "TheLoaiModel");

        $this->HeaderModel = $this->model("web", "HeaderModel");
    }

    public function index($matheloai = 0)
    {
        $theLoai = $this->TheLoaiModel->layThongTinTheLoai($matheloai);

        if (!$theLoai) {
            die("Thể loại không tồn tại");
        }

        $dsPhim = $this->TheLoaiModel->layPhimTheoTheLoai($matheloai);

        $dsTatCaTheLoai = $this->HeaderModel->layTatCaTheLoai();

        $dsQuocGia = $this->HeaderModel->layTatCaQuocGia();

        $this->data['title'] = $theLoai['Tentheloai'];

        $this->data['content'] = "theloai/index";

        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "theloai";

        $this->data['custom_js'][] = "header";

        $this->data['sub_content']['theLoai'] = $theLoai;

        $this->data['sub_content']['dsPhim'] = $dsPhim;

        $this->data['sub_content']['dsTheLoai'] = $dsTatCaTheLoai;

        $this->data['sub_content']['dsQuocGia'] = $dsQuocGia;

        $this->render("layouts/client_layout", $this->data);
    }
}