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
    $routes['chitietphim/index/(\d+)'] = 'ChiTietPhimController/index/$1';
    $routes['chitietphim'] = 'ChiTietPhimController/index';

// Route cho trang xem phim (bao gồm cả bí danh chitietxemphim)
$routes['xem-phim/(\d+)/(\d+)'] = 'XemPhimController/index/$1/$2';
$routes['xem-phim/(\d+)'] = 'XemPhimController/index/$1';
$routes['chitietxemphim/(\d+)/(\d+)'] = 'XemPhimController/index/$1/$2';
$routes['chitietxemphim/(\d+)'] = 'XemPhimController/index/$1';

// Route cho trang tìm kiếm nâng cao
$routes['timkiemnangcao/index'] = 'TimKiemNangCao/index';
$routes['timkiemnangcao'] = 'TimKiemNangCao/index';































// router cho trang admin
$routes['admin/dashboard'] = 'admin/dashboard/index';
$routes['admin/quan-ly-phim'] = 'admin/phim/index';
$routes['admin/them-phim'] = 'admin/phim/themphim';
$routes['admin/quan-ly-tap-phim/(\d+)'] = 'admin/tapphim/chitiettap/$1';
$routes['admin/quan-ly-the-loai'] = 'admin/theloai/index';
$routes['admin/quan-ly-quoc-gia'] = 'admin/quocgia/index';
$routes['admin/quan-ly-nguoi-dung'] = 'admin/nguoidung/index';
$routes['admin/quan-ly-binh-luan'] = 'admin/binhluan/index';
$routes['admin/quan-ly-bao-loi'] = 'admin/baoloi/index';
$routes['admin/danh-gia-phim'] = 'admin/danhgia/index';
