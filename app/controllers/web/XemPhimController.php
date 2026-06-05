<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class XemPhimController extends Controller
{
    private $XemPhimModel;
    private $HeaderModel;
    private $LichSuXemModel;
    private $data = [];


    public function __construct()
    {
        $this->XemPhimModel = $this->model("web", "XemPhimModel");
        $this->HeaderModel = $this->model("web", "HeaderModel");
        $this->LichSuXemModel =
    $this->model("web", "LichSuXemModel");
    }

    public function index($maphim = 0, $matap = 0)
    {
        $phim = $this->XemPhimModel->layThongTinPhim($maphim);
        $chiTietPhimModel =
    $this->model(
        "web",
        "ChiTietPhimModel"
    );

$dsBinhLuan =
    $chiTietPhimModel
        ->layDanhSachBinhLuan(
            $maphim
        );

$this->data['sub_content']['dsBinhLuan']
    = $dsBinhLuan;

$this->data['sub_content']['tongBinhLuan']
    = count($dsBinhLuan);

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
        $diemTB = $this->XemPhimModel->layDiemTrungBinh($maphim);
$soDanhGia = $this->XemPhimModel->demDanhGia($maphim);

        $this->XemPhimModel->tangLuotXem($maphim);

        $this->data['title'] = $phim['Tenphim'];

        $this->data['content'] = "xemphim/index";

        $this->data['css_cdn'][0] = "https://cdn.plyr.io/3.8.4/plyr.css";

        $this->data['custom_css'][0] = "xemphim";

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_js'][1] = "xemphim";

        $this->data['custom_css'][] = "chitietphim";

        $this->data['custom_js'][] ="chitietphim";

        $this->data['js_cdn'][0] = "https://cdn.plyr.io/3.8.4/plyr.js";

        $this->data['sub_content']['phimDeXuat'] = $phimDeXuat;

        $this->data['sub_content']['theLoai'] = $dsTheLoai;

        $this->data['sub_content']['phim'] = $phim;
        $this->data['sub_content']['dsTap'] = $dsTap;
        $this->data['sub_content']['tapHienTai'] = $tapHienTai;
        $this->data['sub_content']['diemTB'] = $diemTB;
$this->data['sub_content']['soDanhGia'] = $soDanhGia;
if(isset($_SESSION['user_login']))
{
    $this->LichSuXemModel
         ->luuLichSu(
             $_SESSION['user_login']['Manguoidung'],
             $matap
         );
}
        

        $this->render("layouts/client_layout", $this->data);
    }
   public function danhGia()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        echo json_encode([
            'success' => false,
            'message' => 'Method không hợp lệ'
        ]);
        exit;
    }

    if (!isset($_SESSION['user_login'])) {

        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập'
        ]);
        exit;
    }

    $maphim = (int)$_POST['maphim'];
    $xephang = (int)$_POST['xephang'];
    $noidung = trim($_POST['noidung']);

    $manguoidung =
        $_SESSION['user_login']['Manguoidung'];

    if ($xephang < 1 || $xephang > 5) {

        echo json_encode([
            'success' => false,
            'message' => 'Số sao không hợp lệ'
        ]);
        exit;
    }

    $daDanhGia = $this->XemPhimModel
        ->kiemTraDanhGia(
            $manguoidung,
            $maphim
        );

    if ($daDanhGia) {

        $this->XemPhimModel->capNhatDanhGia(
            $manguoidung,
            $maphim,
            $xephang,
            $noidung
        );

    } else {

        $this->XemPhimModel->themDanhGia([
            'Maphim' => $maphim,
            'Manguoidung' => $manguoidung,
            'Xephang' => $xephang,
            'Noidung' => $noidung
        ]);
    }

    header('Content-Type: application/json');

    echo json_encode([
        'success' => true
    ]);

    exit;
}
public function baoLoi()
{
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {

        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    if (!isset($_SESSION['user_login'])) {

        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập'
        ]);
        exit;
    }

    $matapphim = (int)$_POST['matapphim'];
    $noidung = trim($_POST['noidung']);

    $manguoidung =
        $_SESSION['user_login']['Manguoidung'];

    $this->XemPhimModel->themBaoLoi(
        $noidung,
        $manguoidung,
        $matapphim
    );

    echo json_encode([
        'success' => true
    ]);

    exit;
}
public function capNhatTienDo()
{
    if(!isset($_SESSION['user_login']))
    {
        exit;
    }

    $matap =
        (int)($_POST['matap'] ?? 0);

    $thoigian =
        (int)($_POST['thoigian'] ?? 0);

    $this->LichSuXemModel
         ->capNhatThoiGian(
             $_SESSION['user_login']['Manguoidung'],
             $matap,
             $thoigian
         );

    echo json_encode([
        'success' => true
    ]);
}
}