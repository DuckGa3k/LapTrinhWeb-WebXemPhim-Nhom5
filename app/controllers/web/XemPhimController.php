<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class XemPhimController extends Controller
{
    private $XemPhimModel;
    private $HeaderModel;
    private $data = [];

    public function __construct()
    {
        $this->XemPhimModel = $this->model("web", "XemPhimModel");
        $this->HeaderModel = $this->model("web", "HeaderModel");
    }

    public function index($maphim = 0, $matap = 0)
    {
        $phim = $this->XemPhimModel->layThongTinPhim($maphim);

        if (!$phim) {
            die("Phim không tồn tại");
        }

        $dsTap = $this->XemPhimModel->layDanhSachTap($maphim);

        // nếu chưa chọn tập thì lấy tập đầu
        if ($matap == 0 && !empty($dsTap)) {
            $matap = $dsTap[0]['Matapphim'];
        }

        $tapHienTai = $this->XemPhimModel->layTapTheoId($matap);
        $phimDeXuat = $this->XemPhimModel->layPhimDeXuat($maphim);
        $dsTheLoai = $this->XemPhimModel->layTheLoaiPhim($maphim);
        $this->XemPhimModel->tangLuotXem($maphim);

        $this->data['title'] = $phim['Tenphim'];

        $this->data['content'] = "xemphim/index";

        $this->data['css_cdn'][0] = "https://cdn.plyr.io/3.8.4/plyr.css";

        $this->data['custom_css'][0] = "xemphim";

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_js'][1] = "xemphim";

        $this->data['js_cdn'][0] = "https://cdn.plyr.io/3.8.4/plyr.js";

        $this->data['sub_content']['phimDeXuat'] = $phimDeXuat;

        $this->data['sub_content']['theLoai'] = $dsTheLoai;

        $this->data['sub_content']['phim'] = $phim;
        $this->data['sub_content']['dsTap'] = $dsTap;
        $this->data['sub_content']['tapHienTai'] = $tapHienTai;

        $this->render("layouts/client_layout", $this->data);
    }
}