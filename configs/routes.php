<?php
    $routes['default_controller'] = 'trangchu';
    $routes['default_action'] = 'index';
    $routes['post/detail/(:num)'] = 'post/detail/$1';

    // Auth (client)
    $routes['dangnhap/index'] = 'DangNhapController/index';
    $routes['dangnhap'] = 'DangNhapController/index';

    $routes['dangky/index'] = 'DangKyController/index';
    $routes['dangky'] = 'DangKyController/index';

    $routes['quen-mat-khau/index'] = 'QuenMatKhauController/index';
    $routes['quen-mat-khau'] = 'QuenMatKhauController/index';

    // Auth (client)
    $routes['dangxuat/index'] = 'DangXuatController/index';
    $routes['dangxuat'] = 'DangXuatController/index';

    // Thông tin cá nhân
    $routes['thongtincanhan'] = 'TTCaNhan/index';
    $routes['thongtincanhan/index'] = 'TTCaNhan/index';

    // Trang chủ ổn định

    $routes['trangchu/index'] = 'trangchu/index';
    $routes['trangchu'] = 'trangchu/index';


    // chi tiết phim
    $routes['chitietphim/(\d+)'] = 'ChiTietPhimController/index/$1';
    $routes['chitietphimcontroller/index/$1'] = 'ChiTietPhimController/index/$1';
    $routes['chitietphim'] = 'ChiTietPhimController/index'; // Route mặc định cho chi tiết phim nếu không có ID

// Route cho trang xem phim
$routes['xem-phim/(\d+)/(\d+)'] = 'XemPhimController/index/$1/$2';
$routes['xem-phim/(\d+)'] = 'XemPhimController/index/$1';
$routes['xem-phim'] = 'XemPhimController/index'; // Route mặc định cho xem phim nếu không có ID


// Route cho trang tìm kiếm nâng cao
$routes['timkiemnangcao/index'] = 'TimKiemNangCao/index';
$routes['timkiemnangcao'] = 'TimKiemNangCao/index';

// Route cho trang thể loại
$routes['theloai/(\d+)'] = 'TheLoaiController/index/$1';
// Route cho trang phim lẻ
$routes['phimle'] = 'DanhSachPhimController/phimle';
// Route cho trang phim bộ
$routes['phimbo'] = 'DanhSachPhimController/phimbo';
// Route cho trang quốc gia
$routes['quocgia/(\d+)'] = 'QuocGiaController/index/$1';


























// router cho trang admin
$routes['admin/dashboard'] = 'admin/dashboard/index';
$routes['admin/quan-ly-phim'] = 'admin/phim/index';
$routes['admin/them-phim'] = 'admin/phim/themphim';
$routes['admin/sua-phim/(\d+)'] = 'admin/phim/suaphim/$1';
$routes['admin/quan-ly-tap-phim/(\d+)'] = 'admin/tapphim/chitiettap/$1';
$routes['admin/quan-ly-the-loai'] = 'admin/theloai/index';
$routes['admin/quan-ly-quoc-gia'] = 'admin/quocgia/index';
$routes['admin/quan-ly-nguoi-dung'] = 'admin/nguoidung/index';
$routes['admin/quan-ly-binh-luan'] = 'admin/binhluan/index';
$routes['admin/quan-ly-bao-loi'] = 'admin/baoloi/index';
$routes['admin/danh-gia-phim'] = 'admin/danhgia/index';
