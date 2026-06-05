<?php
    class Dashboard extends Controller{
        private $DashboardModel;
        private $PhimModel;
        private $data = [];
        private $admin_id = null;
        public function __construct()
        {
            $this->DashboardModel = $this->model("admin","DashboardModel");
            $this->PhimModel = $this->model("admin","PhimModel");
            $this->admin_id = $_SESSION['admin_id']??null;
        }
        public function index(){
            if(is_null($this->admin_id)){
                header("Location: " . _WEB_ROOT . "/dangnhap");
                exit;
            }
            $this->data['content'] = "dashboard/index";
            $this->data['title'] = "Dashboard";
            $this->data['custom_js'][] = "dashboard";
            $this->data['special_link'][0] = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; //thư viện chart.js
            $this->data['sub_content']['tong_so_phim'] = $this->DashboardModel->layTongSoPhim();
            $this->data['sub_content']['so_nguoi_dung_moi'] = $this->DashboardModel->laySoNguoiDungMoiTrongThang();
            $this->data['sub_content']['bao_loi_can_xu_ly'] = $this->DashboardModel->laySoBaoLoiPhimCanXuLy();
            $this->data['sub_content']['binh_luan_can_xu_ly'] = $this->DashboardModel->laySoBaoCaoBinhLuanCanXuLy();
            $this->render("layouts/admin_layout", $this->data);
        }
        public function layTop5PhimTheoLuotXem($thoi_gian = "month"){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $labelsTenPhim = []; // Mảng chứa tên các phim
            $dataLuotXem = [];  // Mảng chứa số lượt xem tương ứng
            $top_5_phim_theo_luot_xem = $this->DashboardModel->layTop5PhimXemNhieuNhatTheoThang();
            switch($thoi_gian){
                case "year": $top_5_phim_theo_luot_xem = $this->DashboardModel->layTop5PhimXemNhieuNhatTheoNam();break;
                case "all-time": $top_5_phim_theo_luot_xem = $this->DashboardModel->layTop5PhimXemNhieuNhatToanThoiGian();break;
            }
            foreach($top_5_phim_theo_luot_xem as $top){
                $labelsTenPhim[] = $this->PhimModel->layTenPhimTheoMa($top['Maphim']);
                $dataLuotXem[] = $top['soluong'];
            }
            $response['labels_ten_phim'] = $labelsTenPhim;
            $response['data_luot_xem'] = $dataLuotXem;
            echo json_encode($response);
        }
        public function layXuHuongLuotXem($thoi_gian = "month"){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $labelsThoiGian = []; //có thể là ngày trong tháng, tháng trong năm hoặc các năm
            $dataLuotXem = [];
            
            switch($thoi_gian){
                case "year":{
                    $xu_huong_luot_xem = $this->DashboardModel->layXuHuongLuotXemTheoNam();
                    foreach($xu_huong_luot_xem as $xu_huong){
                        $labelsThoiGian[] = "Tháng " . $xu_huong['thang'];
                        $dataLuotXem[] = $xu_huong['soluong'];
                    }
                    break;
                } 
                case "all-time":{
                    $xu_huong_luot_xem = $this->DashboardModel->layXuHuongLuotXemToanThoiGian();
                    foreach($xu_huong_luot_xem as $xu_huong){
                        $labelsThoiGian[] = "Năm " . $xu_huong['nam'];
                        $dataLuotXem[] = $xu_huong['soluong'];
                    }
                    break;
                }
                default: { //mặc định là lấy theo tháng
                    $xu_huong_luot_xem = $this->DashboardModel->layXuHuongLuotXemTheoThang();
                    foreach($xu_huong_luot_xem as $xu_huong){
                        $labelsThoiGian[] = date("d/m/y", strtotime($xu_huong['ngay']));
                        $dataLuotXem[] = $xu_huong['soluong'];
                    }
                }
            }
            
            $response['labels_thoi_gian'] = $labelsThoiGian;
            $response['data_luot_xem'] = $dataLuotXem;
            echo json_encode($response);
        }
        public function layTop5PhimTheoBaoLoiChuaXuLy(){
            if(is_null($this->admin_id)){
                echo json_encode(["message"=>"Bạn cần đăng nhập để thực hiện chức năng"]);
                exit;
            }
            $labelsTenPhim = [];
            $dataBaoLoi = [];
            $top_5_phim_theo_bao_loi = $this->DashboardModel->layTop5PhimNhieuBaoLoiChuaXuLy();
            foreach($top_5_phim_theo_bao_loi as $top){
                $labelsTenPhim[] = $top['tenphim'];
                $dataBaoLoi[] = $top['soluong'];
            }
            $response['labels_ten_phim'] = $labelsTenPhim;
            $response['data_bao_loi'] = $dataBaoLoi;
            echo json_encode($response);

        }
    }