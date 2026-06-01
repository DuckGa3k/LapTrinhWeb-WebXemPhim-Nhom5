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

    // Trang chủ ổn định
    $routes['trangchu/index'] = 'trangchu/index';
    $routes['trangchu'] = 'trangchu/index';
