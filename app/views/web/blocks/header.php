<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<?php
$dsTheLoai = $dsTheLoai ?? [];
$dsQuocGia = $dsQuocGia ?? [];
?>
<body style="background-color: #2B2B2B;">

    <!-- HEADER -->
    <header id="header" class="container-fluid sticky-top">
        <div class="row justify-content-between py-1 pt-md-2 m-auto">

            <!-- Logo -->
            <div class="beBlur col-4 col-sm-3 col-lg-2 order-1">
                <a href="<?php echo _WEB_ROOT; ?>"
                    class="d-flex justify-content-center align-items-center p-0 text-decoration-none">

                    <img src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/logo.png"
                        alt="logo"
                        width="50">

                    <p id="logo-text" class="mb-0 ps-2 fs-2 text-white">
                        MovieHub
                    </p>
                </a>
            </div>

            <!-- Hamburger -->
            <div class="beBlur d-flex d-xl-none col-2 col-md-1 order-5 align-items-center justify-content-center p-0">
                <button id="btn-burger" type="button" class="bg-transparent border-0 rounded-pill">

                    <img src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/hamburger-icon.png"
                        alt="burger-icon"
                        width="55"
                        height="28">

                </button>
            </div>

            <!-- Đăng nhập đăng ký / Dropdown thông tin cá nhân -->
            <div class="beBlur col-3 d-none d-lg-flex order-4 gap-2 align-items-center">
                <?php if(isset($_SESSION['user_login']) && !empty($_SESSION['user_login'])): ?>
                    <?php
                        $userLogin = $_SESSION['user_login'];
                        $tenHienThi = $userLogin['Tenhienthi'] ?? ($userLogin['tenhienthi'] ?? ($userLogin['Email'] ?? 'Tài khoản'));
                    ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="text-truncate" style="display:inline-block;max-width:140px;vertical-align:middle;"> <?php echo htmlspecialchars($tenHienThi); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?php echo _WEB_ROOT; ?>/thongtincanhan">
                                    Thông tin cá nhân
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo _WEB_ROOT; ?>/dangxuat">
                                    Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="w-50">
                        <a href="<?php echo _WEB_ROOT; ?>/dangnhap">
                            <button type="button" class="w-100 btn btn-outline-primary rounded-pill">Đăng nhập</button>
                        </a>
                    </div>

                    <div class="w-50">
                        <a href="<?php echo _WEB_ROOT; ?>/dangky">
                            <button type="button" class="w-100 btn btn-primary rounded-pill">Đăng ký</button>
                        </a>
                    </div>
                <?php endif; ?>
            </div>


            <!-- Search -->
            <div class="beBlur d-flex col-12 col-md-7 col-lg-5 col-xl-6 order-last order-md-3 position-relative align-items-center justify-content-center pt-1 m-auto">

                <input id="search-bar"
                    class="w-100 ps-2 bg-transparent text-white"
                    type="search"
                    placeholder="Tìm kiếm phim..."
                    autocomplete="off">

                <img id="search-icon"
                    src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/search-icon.png"
                    alt="search-icon"
                    class="position-absolute end-0 p-0">

            </div>
        </div>

        <!-- NAV DESKTOP -->
        <div id="nav-bar"
            class="d-none d-xl-flex m-auto mt-2 justify-content-around align-items-center">

            <!-- Trang chủ -->
            <div>
                <a href="<?php echo _WEB_ROOT; ?>"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <img class="nav-icon"
                        src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/home-icon.png"
                        alt="home-icon">

                    Trang Chủ
                </a>
            </div>


            <!-- Chủ đề -->
            <div>
                <a href="#"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <img class="nav-icon"
                        src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/category-icon.png"
                        alt="category-icon">

                    Chủ Đề
                </a>
            </div>

            <!-- Thể loại -->
            <div id="tag" class="position-relative">

                <a href="#"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <i class="fa-solid fa-layer-group nav-icon"></i>

                    Thể Loại
                </a>

                <img class="arrow"
                    src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/arrow-down.png"
                    alt="arrow-down">

                </a>

                <div id="sub-tag" class="container position-absolute px-4">

                    <div class="row mt-2 mb-2">

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Hành động</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Phiêu lưu</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Giả tưởng</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Siêu nhiên</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Lãng mạn</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Drama</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Hài hước</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Gia đình</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Học đường</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Tâm lý</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Slice Of Life</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Anime</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-tag-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Phép thuật</span>
                            <div class="sub-tag-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                    </div>

                </div>
            </div>
            <!-- Phim lẻ -->
            <div>
                <a href="#"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <i class="fa-solid fa-film nav-icon"></i>

                    Phim Lẻ
                </a>
            </div>

            <!-- Phim bộ -->
            <div>
                <a href="#"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <i class="fa-solid fa-tv nav-icon"></i>

                    Phim Bộ
                </a>
            </div>

            <!-- Quốc gia -->
            <div id="rank" class="position-relative">

                <a href="#"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <img class="nav-icon"
                        src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/group-icon.png"
                        alt="world-icon">

                    Quốc Gia

                    <img class="arrow"
                        src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/arrow-down.png"
                        alt="arrow-down">

                </a>

                <div id="sub-rank" class="container position-absolute px-4">

                    <div class="row mt-2 mb-2">

                        <a href="#" class="sub-rank-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Việt Nam</span>
                            <div class="sub-rank-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-rank-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Hàn Quốc</span>
                            <div class="sub-rank-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-rank-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Trung Quốc</span>
                            <div class="sub-rank-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                        <a href="#" class="sub-rank-item-container position-relative col-3 px-3 py-2 text-white fw-bold text-decoration-none">
                            <span>Mỹ</span>
                            <div class="sub-rank-item-overlay position-absolute top-0 start-0 h-100"></div>
                        </a>

                    </div>

                </div>
            </div>

            <!-- Tìm kiếm nâng cao -->
            <div>
                <a href="<?php echo _WEB_ROOT; ?>/timkiemnangcao"
                    class="navigation-link px-3 py-2 text-white fw-bold text-decoration-none">

                    <img class="nav-icon"
                        src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/advanced_search.png"
                        alt="advanced_search">

                    Tìm Kiếm Nâng Cao
                </a>
            </div>

        </div>
    </header>
<!-- SIDE NAV MOBILE -->
<div id="side-nav">

    <!-- Thể loại -->
    <div id="side-nav-tag">

        <div class="d-flex justify-content-between align-items-center">

            <span>Thể loại</span>

            <img
                class="arrow"
                src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/arrow-down.png"
                width="15">

        </div>

    </div>

    <!-- Quốc gia -->
    <div id="side-nav-rank">

        <div class="d-flex justify-content-between align-items-center">

            <span>Quốc gia</span>

            <img
                class="arrow"
                src="<?php echo _WEB_ROOT; ?>/public/assets/web/images/arrow-down.png"
                width="15">

        </div>

    </div>

</div>
</body>

</html>