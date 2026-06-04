<?php

require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");

class DanhSachPhimController extends Controller
{
    private $DanhSachPhimModel;

    private $HeaderModel;

    private $data = [];

    public function __construct()
    {
        $this->DanhSachPhimModel =
            $this->model("web", "DanhSachPhimModel");

        $this->HeaderModel =
            $this->model("web", "HeaderModel");
    }

    public function phimle()
    {
        $dsPhim =
            $this->DanhSachPhimModel
                ->layDanhSachTheoDangPhim(0);

        $dsTatCaTheLoai =
            $this->HeaderModel
                ->layTatCaTheLoai();

        $dsQuocGia =
            $this->HeaderModel
                ->layTatCaQuocGia();

        $this->data['title'] = "Phim lẻ";

        $this->data['content'] =
            "danhsachphim/index";

        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "theloai";

        $this->data['custom_js'][] = "header";

        $this->data['sub_content']['titlePage']
            = "Phim lẻ";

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

    public function phimbo()
    {
        $dsPhim =
            $this->DanhSachPhimModel
                ->layDanhSachTheoDangPhim(1);

        $dsTatCaTheLoai =
            $this->HeaderModel
                ->layTatCaTheLoai();

        $dsQuocGia =
            $this->HeaderModel
                ->layTatCaQuocGia();

        $this->data['title'] = "Phim bộ";

        $this->data['content'] =
            "danhsachphim/index";

        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "theloai";

        $this->data['custom_js'][] = "header";

        $this->data['sub_content']['titlePage']
            = "Phim bộ";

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
