<?php
$dsTheLoai = $dsTheLoai ?? [];
$dsQuocGia = $dsQuocGia ?? [];
?>
<?php

$headerModel =
    $this->model("web","HeaderModel");

$dsTheLoai =
    $headerModel->layTatCaTheLoai();

$dsQuocGia =
    $headerModel->layTatCaQuocGia();

?>
<header class="site-header">


    <div class="container-fluid">

        <div class="header-top">

            <!-- LOGO -->
            <a href="<?= _WEB_ROOT ?>" class="logo-area">

                <img
                    src="<?= _WEB_ROOT ?>/public/assets/web/images/logo.png"
                    alt="logo">

                <span>MovieHub</span>

            </a>

            <!-- SEARCH -->
           <form
    class="search-area"
    action="<?= _WEB_ROOT ?>/Timkiemnangcao/index"
    method="GET">

    <input
        type="search"
        name="q"
        placeholder="Tìm kiếm phim...">

    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</form>

            <!-- USER -->
            <div class="user-area">

                <?php if (isset($_SESSION['user_login'])): ?>

                    <?php
                    $user = $_SESSION['user_login'];

                    $tenHienThi =
                        $user['Tenhienthi']
                        ?? $user['Email'];
                    ?>

                    <div class="dropdown">

                        <button
                            class="btn btn-outline-light dropdown-toggle"
                            data-bs-toggle="dropdown">

                            <?= htmlspecialchars($tenHienThi) ?>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= _WEB_ROOT ?>/thongtincanhan">

                                    Thông tin cá nhân

                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= _WEB_ROOT ?>/dangxuat">

                                    Đăng xuất

                                </a>

                            </li>

                        </ul>

                    </div>

                <?php else: ?>

                    <a
                        href="<?= _WEB_ROOT ?>/dangnhap"
                        class="btn btn-outline-primary">

                        Đăng nhập

                    </a>

                    <a
                        href="<?= _WEB_ROOT ?>/dangky"
                        class="btn btn-primary">

                        Đăng ký

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- NAVIGATION -->

        <nav class="main-nav">

            <nav class="main-nav">

                <a href="<?= _WEB_ROOT ?>" class="nav-item">
                    <i class="fa-solid fa-house"></i>
                    <span>Trang chủ</span>
                </a>

                <a href="<?= _WEB_ROOT ?>/ChuDeController" class="nav-item">
                    <i class="fa-solid fa-tags"></i>
                    <span>Chủ đề</span>
                </a>

                <!-- THỂ LOẠI -->

                <div class="nav-dropdown">

                    <button class="nav-link-btn">

                        <i class="fa-solid fa-layer-group"></i>

                        <span>Thể loại</span>

                        <i class="fa-solid fa-chevron-down small-arrow"></i>

                    </button>

                    <div class="dropdown-panel">

                        <?php foreach ($dsTheLoai as $theLoai): ?>

                            <a
                                href="<?= _WEB_ROOT ?>/TheLoaiController/index/<?= $theLoai['Matheloai'] ?>">

                                <?= htmlspecialchars($theLoai['Tentheloai']) ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

                <a
                    href="<?= _WEB_ROOT ?>/DanhSachPhimController/phimle"
                    class="nav-item">

                    <i class="fa-solid fa-film"></i>

                    <span>Phim lẻ</span>

                </a>

                <a
                    href="<?= _WEB_ROOT ?>/DanhSachPhimController/phimbo"
                    class="nav-item">

                    <i class="fa-solid fa-tv"></i>

                    <span>Phim bộ</span>

                </a>

                <!-- QUỐC GIA -->

                <div class="nav-dropdown">

                    <button class="nav-link-btn">

                        <i class="fa-solid fa-earth-asia"></i>

                        <span>Quốc gia</span>

                        <i class="fa-solid fa-chevron-down small-arrow"></i>

                    </button>

                    <div class="dropdown-panel">

                        <?php foreach ($dsQuocGia as $quocGia): ?>

                            <a
                                href="<?= _WEB_ROOT ?>/QuocGiaController/index/<?= $quocGia['Maquocgia'] ?>">

                                <?= htmlspecialchars($quocGia['Tenquocgia']) ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

                <a
                    href="<?= _WEB_ROOT ?>/timkiemnangcao"
                    class="nav-item">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <span>Tìm kiếm nâng cao</span>

                </a>


            </nav>


        </nav>

    </div>


</header>