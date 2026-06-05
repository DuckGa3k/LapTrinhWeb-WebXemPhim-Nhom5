<?php
require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");
class TrangChu extends Controller
{
    private $data = [];
    private $trangChuModel;

    public function __construct()
    {
        $this->trangChuModel = $this->model("web", "TrangChuModel");
    }
   
    public function index()
    {
        // Cấu hình phân trang
        $perPage = 12; // Số lượng phim hiển thị trên mỗi trang
        $currentPage = max(1, isset($_GET['page']) ? (int)$_GET['page'] : 1);
        $offset = ($currentPage - 1) * $perPage;

        // Lấy tổng số phim từ DB để tính số trang
        $totalPhims = $this->trangChuModel->demTongSoPhim();
        $totalPages = (int)ceil($totalPhims / $perPage);

        // Chỉ lấy đúng danh sách phim cho trang hiện tại từ DB (Hiệu suất cao)
        $phims = $this->trangChuModel->layDanhSachPhim($perPage, $offset);

        // Chuyển đổi ID ảnh Cloudinary thành URL
        foreach ($phims as &$phim) {
            // Lấy URL cho poster (ảnh dọc)
            $phim['poster_url'] = CloudinaryHelper::getImageUrl($phim['poster_public_id']);
            // Lấy URL cho thumbnail (ảnh ngang)
            $phim['thumbnail_url'] = CloudinaryHelper::getImageUrl($phim['thumbnail_public_id']);
        }

        // Lấy phim đề cử (ví dụ lấy 4 phim đầu tiên)
        $phimDeCu = $this->trangChuModel->layDanhSachPhim(4, 0);
        foreach ($phimDeCu as &$pdc) {
            $pdc['poster_url'] = CloudinaryHelper::getImageUrl($pdc['poster_public_id']);
        }

        // Lấy Top phim tuần và xử lý ảnh
        $topPhims = $this->trangChuModel->layTopPhim(5);
        foreach ($topPhims as &$tp) {
            $tp['poster_url'] = CloudinaryHelper::getImageUrl($tp['poster_public_id']);
        }
        //lấy top phim về điểm IMDB
      //  $topPhimsDiem = $this->trangChuModel->layTopPhimDiem(5);
        //foreach ($topPhimsDiem as &$tpd) {
          //  $tpd['poster_url'] = CloudinaryHelper::getImageUrl($tpd['poster_public_id']);
        //}
        $this->data['sub_content']['phimDeCu'] = $phimDeCu;
        $this->data['sub_content']['phims'] = $phims;
        $this->data['sub_content']['currentPage'] = $currentPage;
        $this->data['sub_content']['totalPages'] = $totalPages;
        $this->data['sub_content']['perPage'] = $perPage;
        $this->data['sub_content']['topPhims'] = $topPhims;
        //$this->data['sub_content']['topPhimsDiem'] = $topPhimsDiem;
        $this->data['sub_content']['totalPhims'] = $totalPhims;

        $this->data['content'] = 'trangchu/index';
        $this->data['title'] = 'Trang chủ';
        
        // Thêm 'chitietphim' vào custom_css để sử dụng các class .recommend-grid
        $this->data['custom_css'] = ['header', 'footer', 'chitietphim'];
        $this->data['custom_js'] = ['header'];

        $this->render('layouts/client_layout', $this->data);
    }
}
