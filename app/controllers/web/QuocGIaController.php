<?php

require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");

class QuocGiaController extends Controller
{
    private $QuocGiaModel;

    private $HeaderModel;

    private $data = [];

    public function __construct()
    {
        $this->QuocGiaModel =
            $this->model("web", "QuocGiaModel");

        $this->HeaderModel =
            $this->model("web", "HeaderModel");
    }

    public function index($maquocgia = 0)
    {
        $quocGia =
            $this->QuocGiaModel
                ->layThongTinQuocGia($maquocgia);

        if (!$quocGia) {
            die("Quốc gia không tồn tại");
        }

        $dsPhim =
            $this->QuocGiaModel
                ->layPhimTheoQuocGia($maquocgia);

        $dsTatCaTheLoai =
            $this->HeaderModel
                ->layTatCaTheLoai();

        $dsQuocGia =
            $this->HeaderModel
                ->layTatCaQuocGia();

        $this->data['title'] =
            $quocGia['Tenquocgia'];

        $this->data['content'] =
            "quocgia/index";

        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "theloai";

        $this->data['custom_js'][] = "header";

        $this->data['sub_content']['quocGia']
            = $quocGia;

        $this->data['sub_content']['dsPhim']
            = $dsPhim;

        $this->data['sub_content']['dsTheLoai']
            = $dsTatCaTheLoai;

        $this->data['sub_content']['dsQuocGia']
            = $dsQuocGia;

        $this->render(
            "layouts/client_layout",
            $this->data
        );
    }
}
