<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); 


class Timkiemnangcao extends Controller {
    private $data = [];
    private $model;

    public function __construct() {
        $this->model = $this->model("web", "TimKiemNangCaoModel");
    }

    public function index() {
        $this->data['content'] = "timkiemnangcao/index";
        $this->data['title'] = "Tìm kiếm nâng cao";
        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "timkiem";
        $this->data['custom_css'][] = "chitietphim";
        $this->data['custom_js'][] = "header";
        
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
        $this->data['sub_content']['filters'] = $filters;
        $this->data['sub_content']['limit'] = $limit;
        $this->data['sub_content']['currentPage'] = $currentPage;
        $this->data['sub_content']['offset'] = $offset;
        $this->data['sub_content']['listTheLoai'] = $listTheLoai;
        $this->data['sub_content']['listQuocGia'] = $listQuocGia;
        $this->data['sub_content']['listNam'] = $listNam;
        $this->data['sub_content']['movies'] = $movies;
        $this->data['sub_content']['totalMovies'] = $totalMovies;
        $this->data['sub_content']['totalPages'] = $totalPages;
        $this->render("layouts/client_layout", $this->data);
    }
}
?>