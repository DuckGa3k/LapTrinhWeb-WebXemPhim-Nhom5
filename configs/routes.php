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

    // Trang chủ ổn định

    $routes['trangchu/index'] = 'trangchu/index';
    $routes['trangchu'] = 'trangchu/index';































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

