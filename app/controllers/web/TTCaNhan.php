<?php

class TTCaNhan extends Controller {

    private $TTCaNhanModel;
    private $data = [];

    public function __construct() {

        $this->TTCaNhanModel = $this->model("web", "TTCaNhanModel");
    }

    public function index() {

        // GIẢ LẬP SESSION ĐỂ TEST
        $_SESSION['manguoidung'] = 5;

        $manguoidung = $_SESSION['manguoidung'];

        $this->data['title'] = "Thông tin cá nhân";

        $this->data['content'] = "thongtincanhan/index";

        $this->data['custom_css'] = [
            "header",
            "footer",
            "thongtincanhan"
        ];

        $user = $this->TTCaNhanModel->getUserInfo($manguoidung);

        $watchlist = $this->TTCaNhanModel->getWatchlist($manguoidung);

        $lichsu = $this->TTCaNhanModel->getLichSu($manguoidung);

        $this->data['sub_content'] = [

            'user' => $user ?: [],

            'watchlist' => $watchlist ?: [],

            'lichsu' => $lichsu ?: []
        ];

        $this->render("layouts/client_layout", $this->data);
    }

    // =========================
    // UPDATE USER
    // =========================

    public function update() {

        if (!isset($_SESSION['manguoidung'])) {

            die("Chưa đăng nhập");
        }

        $manguoidung = $_SESSION['manguoidung'];

        $data = [

            'Tenhienthi' => $_POST['tenhienthi'] ?? '',

            'Email' => $_POST['email'] ?? '',

            'SDT' => $_POST['sdt'] ?? '',

            'Gioitinh' => $_POST['gioitinh'] ?? '',

            'Ngaysinh' => $_POST['ngaysinh'] ?? ''
        ];

        // =========================
        // UPLOAD AVATAR
        // =========================

        if (!empty($_FILES['avatar']['name'])) {

            $targetDir = "./public/uploads/avatar/";

            if (!file_exists($targetDir)) {

                mkdir($targetDir, 0777, true);
            }

            $fileName =
                time() . "_" . basename($_FILES['avatar']['name']);

            $targetFile = $targetDir . $fileName;

            move_uploaded_file(
                $_FILES['avatar']['tmp_name'],
                $targetFile
            );

            $data['Avatar'] =
                _WEB_ROOT . "/public/uploads/avatar/" . $fileName;
        }

        $this->TTCaNhanModel->updateUser($manguoidung, $data);

        header("Location: " . _WEB_ROOT . "/ttcanhan");

        exit;
    }

    // =========================
    // DELETE WATCHLIST
    // =========================

    public function xoaWatchlist($maphim) {

        if (!isset($_SESSION['manguoidung'])) {

            die("Chưa đăng nhập");
        }

        $manguoidung = $_SESSION['manguoidung'];

        $this->TTCaNhanModel
            ->deleteWatchlist($manguoidung, $maphim);

        header("Location: " . _WEB_ROOT . "/ttcanhan");

        exit;
    }

    // =========================
    // DELETE HISTORY
    // =========================

    public function xoaLichSu($malichsu) {

        if (!isset($_SESSION['manguoidung'])) {

            die("Chưa đăng nhập");
        }

        $this->TTCaNhanModel
            ->deleteLichSu($malichsu);

        header("Location: " . _WEB_ROOT . "/ttcanhan");

        exit;
    }
}
