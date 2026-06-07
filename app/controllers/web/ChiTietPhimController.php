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

        $dsBinhLuan = $this->ChiTietPhimModel
    ->layDanhSachBinhLuan($maphim);

$this->data['sub_content']['dsBinhLuan']
    = $dsBinhLuan;

$this->data['sub_content']['tongBinhLuan']
    = count($dsBinhLuan);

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
    public function themBinhLuan()
{
    if (!isset($_SESSION['user_login'])) {

        echo json_encode([
            'success' => false,
            'message' => 'Chưa đăng nhập'
        ]);
        exit;
    }

    $noiDung = trim($_POST['noidung'] ?? '');
    $maPhim = $_POST['maphim'] ?? 0;

    if ($noiDung == '') {

        echo json_encode([
            'success' => false,
            'message' => 'Nội dung rỗng'
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $this->ChiTietPhimModel->themBinhLuan(
        $noiDung,
        $maNguoiDung,
        $maPhim,
        null
    );

    echo json_encode([
        'success' => true,
    ]);

    exit;
}
    public function themReply()
{
    if (!isset($_SESSION['user_login'])) {
        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    $noiDung = trim($_POST['noidung']);
    $maPhim = $_POST['maphim'];
    $maCha = $_POST['mabinhluancha'];
    $maNguoiDung = $_SESSION['user_login']['Manguoidung'];

    $this->ChiTietPhimModel->themBinhLuan(
        $noiDung,
        $maNguoiDung,
        $maPhim,
        $maCha
    );
    echo json_encode([
        'success' => true,
        'ten' => $_SESSION['user_login']['Tenhienthi'],
        'avatar' => $_SESSION['user_login']['Avatar'] ?? '',
        'noiDung' => $noiDung,
        'ngayTao' => date('Y-m-d H:i:s')
    ]);

    exit;
}

public function toggleLike()
{
    if(!isset($_SESSION['user_login']))
    {
        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $maBinhLuan =
        $_POST['mabinhluan'];

    $liked =
        $this->ChiTietPhimModel
        ->toggleLike(
            $maNguoiDung,
            $maBinhLuan
        );

    $tong =
        $this->ChiTietPhimModel
        ->demLike(
            $maBinhLuan
        );

    echo json_encode([
        'success' => true,
        'liked' => $liked,
        'tong' => $tong
    ]);

    exit;
}
public function themWatchlist()
{
    header('Content-Type: application/json');

    if(!isset($_SESSION['user_login']))
    {
        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập'
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $maPhim =
        $_POST['maphim'] ?? 0;

    if(
        $this->ChiTietPhimModel->daCoTrongWatchlist(
            $maNguoiDung,
            $maPhim
        )
    )
    {
        echo json_encode([
            'success' => false,
            'message' => 'Đã có trong watchlist'
        ]);
        exit;
    }

    $this->ChiTietPhimModel->themWatchlist(
        $maNguoiDung,
        $maPhim
    );

    echo json_encode([
        'success' => true
    ]);
}
public function toggleYeuThich()
{
    header('Content-Type: application/json');

    if(!isset($_SESSION['user_login']))
    {
        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập'
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $maPhim =
        $_POST['maphim'] ?? 0;

    if(
        $this->ChiTietPhimModel->daYeuThich(
            $maNguoiDung,
            $maPhim
        )
    )
    {
        $this->ChiTietPhimModel->xoaYeuThich(
            $maNguoiDung,
            $maPhim
        );

        echo json_encode([
            'success' => true,
            'action' => 'remove'
        ]);
    }
    else
    {
        $this->ChiTietPhimModel->themYeuThich(
            $maNguoiDung,
            $maPhim
        );

        echo json_encode([
            'success' => true,
            'action' => 'add'
        ]);
    }
}
public function xoaBinhLuan()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_login'])) {
        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $maBinhLuan =
        $_POST['mabinhluan'] ?? 0;

    $result =
        $this->ChiTietPhimModel->xoaBinhLuan(
            $maBinhLuan,
            $maNguoiDung
        );

    echo json_encode([
        'success' => $result ? true : false
    ]);
}
public function suaBinhLuan()
{
    $maBinhLuan =
        $_POST['mabinhluan'];

    $noiDung =
        $_POST['noidung'];

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $result =
        $this->ChiTietPhimModel
            ->suaBinhLuan(
                $maBinhLuan,
                $noiDung,
                $maNguoiDung
            );

    echo json_encode([
        'success' => $result
    ]);
}
public function baoCaoBinhLuan()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_login']))
    {
        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    $maNguoiDung =
        $_SESSION['user_login']['Manguoidung'];

    $maBinhLuan =
        $_POST['mabinhluan'] ?? 0;

    $noiDung =
        trim(
            $_POST['noidung'] ?? ''
        );

    if(empty($noiDung))
    {
        echo json_encode([
            'success' => false
        ]);
        exit;
    }

    $result =
        $this->ChiTietPhimModel
            ->baoCaoBinhLuan(
                $maNguoiDung,
                $maBinhLuan,
                $noiDung
            );

    echo json_encode([
        'success' => $result
    ]);
}
}
