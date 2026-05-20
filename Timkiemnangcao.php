<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); 
require_once 'app/models/web/TimKiemNangCaoModel.php';

class Timkiemnangcao extends Controller {
    /** @var TimKiemNangCaoModel */
    private $model;

    public function __construct() {
        $this->model = new TimKiemNangCaoModel(); 
    }

    public function index() {
        $filters = [
            'ten_phim'     => $_GET['q'] ?? '',
            'dang_phim'    => isset($_GET['type']) && $_GET['type'] !== '' ? $_GET['type'] : '',
            'trang_thai'   => isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : '',
            'the_loai'     => $_GET['genres'] ?? [],       
            'quoc_gia'     => $_GET['countries'] ?? [],    
            'nam_san_xuat' => $_GET['years'] ?? []         
        ];

        $limit = 12; 
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset = ($currentPage - 1) * $limit;

        $listTheLoai = $this->model->getTheLoai();
        $listQuocGia = $this->model->getQuocGia();
        $listNam = range((int)date('Y'), 2000); 

        $movies = $this->model->searchMovies($filters, $limit, $offset);
        $totalMovies = $this->model->countTotalMovies($filters);
        $totalPages = ceil($totalMovies / $limit);

        require_once _DIR_ROOT . '/app/views/web/timkiemnangcao/index.php';
    }
}
?>