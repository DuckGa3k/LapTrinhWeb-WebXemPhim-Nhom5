<?php

require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php");

$user_data = $user ?? [];
$watchlist_data = $watchlist ?? [];
$lichsu_data = $lichsu ?? [];

// =========================
// AVATAR
// =========================

$avatarUrl = !empty($user_data['Avatar'])
    ? $user_data['Avatar']
    : 'https://ui-avatars.com/api/?name=' .
        urlencode($user_data['Tenhienthi'] ?? 'User') .
        '&background=18181b&color=ffffff&size=256';

?>

<div class="profile-main-container">

    <div class="profile-layout-grid">

        <!-- SIDEBAR -->
        <div class="profile-sidebar-wrapper">

            <div class="profile-info-card">

                <form
                    action="<?php echo _WEB_ROOT; ?>/ttcanhan/update"
                    method="POST"
                    enctype="multipart/form-data"
                    class="profile-data-form">

                    <!-- AVATAR -->
                    <div class="profile-avatar-container">

                        <img
                            src="<?php echo $avatarUrl; ?>"
                            alt="Avatar"
                            id="avatar-preview"
                            class="profile-user-avatar"
                            onerror="this.onerror=null;
                            this.src='https://ui-avatars.com/api/?name=User&background=18181b&color=ffffff&size=256';">

                        <label
                            for="avatar-upload"
                            class="profile-upload-badge">

                            <i class="fas fa-camera"></i>

                        </label>

                        <input
                            type="file"
                            id="avatar-upload"
                            name="avatar"
                            accept="image/*"
                            hidden>

                    </div>

                    <h3 class="profile-user-name">

                        <?php
                        echo htmlspecialchars(
                            $user_data['Tenhienthi']
                            ?? 'Thành viên'
                        );
                        ?>

                    </h3>

                    <p class="profile-user-status">

                        <span class="profile-role-tag">

                            <?php
                            echo htmlspecialchars(
                                $user_data['Vaitro']
                                ?? 'Thành viên'
                            );
                            ?>

                        </span>

                    </p>

                    <!-- FORM -->
                    <div class="profile-form-grid">

                        <div class="profile-input-group">

                            <label>Tên hiển thị</label>

                            <input
                                type="text"
                                name="tenhienthi"
                                required
                                value="<?php
                                echo htmlspecialchars(
                                    $user_data['Tenhienthi']
                                    ?? ''
                                );
                                ?>">

                        </div>

                        <div class="profile-input-group">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                required
                                value="<?php
                                echo htmlspecialchars(
                                    $user_data['Email']
                                    ?? ''
                                );
                                ?>">

                        </div>

                        <div class="profile-input-group">

                            <label>Số điện thoại</label>

                            <input
                                type="text"
                                name="sdt"
                                value="<?php
                                echo htmlspecialchars(
                                    $user_data['SDT']
                                    ?? ''
                                );
                                ?>">

                        </div>

                        <div class="profile-input-group">

                            <label>Giới tính</label>

                            <select name="gioitinh">

                                <option
                                    value="Nam"
                                    <?php
                                    echo (($user_data['Gioitinh'] ?? '')
                                        == 'Nam')
                                        ? 'selected'
                                        : '';
                                    ?>>

                                    Nam

                                </option>

                                <option
                                    value="Nữ"
                                    <?php
                                    echo (($user_data['Gioitinh'] ?? '')
                                        == 'Nữ')
                                        ? 'selected'
                                        : '';
                                    ?>>

                                    Nữ

                                </option>

                                <option
                                    value="Khác"
                                    <?php
                                    echo (($user_data['Gioitinh'] ?? '')
                                        == 'Khác')
                                        ? 'selected'
                                        : '';
                                    ?>>

                                    Khác

                                </option>

                            </select>

                        </div>

                        <div class="profile-input-group profile-group-full">

                            <label>Ngày sinh</label>

                            <input
                                type="date"
                                name="ngaysinh"
                                value="<?php
                                echo htmlspecialchars(
                                    $user_data['Ngaysinh']
                                    ?? ''
                                );
                                ?>">

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="profile-btn-submit"
                        id="save-profile-btn"
                        disabled>

                        Lưu thông tin

                    </button>

                </form>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="profile-content-wrapper">

            <!-- WATCHLIST -->
            <div class="profile-section-box">

                <div class="profile-section-header">

                    <h2 class="profile-section-title">

                        <i class="fas fa-bookmark text-danger"></i>

                        Watchlist

                    </h2>

                    <span class="profile-section-count">

                        <?php echo count($watchlist_data); ?>
                        phim

                    </span>

                </div>

                <?php if (!empty($watchlist_data)): ?>

                    <div class="profile-movie-grid">

                        <?php foreach ($watchlist_data as $item): ?>

                            <?php

                            $posterUrl =
                                !empty($item['poster_public_id'])
                                ? CloudinaryHelper::getImageUrl(
                                    $item['poster_public_id']
                                )
                                : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200';

                            ?>

                            <div class="profile-movie-card">

                                <div class="profile-card-thumb">

                                    <img
                                        src="<?php echo $posterUrl; ?>"
                                        alt="Poster"
                                        class="profile-movie-poster"
                                        loading="lazy"
                                        onerror="this.onerror=null;
                                        this.src='https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200';">

                                    <div class="profile-card-overlay">

                                        <a
                                            href="<?php echo _WEB_ROOT; ?>/chitietphim/<?php echo $item['Maphim']; ?>"
                                            class="profile-btn-play">

                                            <i class="fas fa-play"></i>

                                        </a>

                                        <a
                                            href="<?php echo _WEB_ROOT; ?>/ttcanhan/xoaWatchlist/<?php echo $item['Maphim']; ?>"
                                            class="profile-btn-delete-item">

                                            <i class="fas fa-trash"></i>

                                        </a>

                                    </div>

                                </div>

                                <div class="profile-card-info">

                                    <h4 class="profile-movie-title">

                                        <?php
                                        echo htmlspecialchars(
                                            $item['Tenphim']
                                        );
                                        ?>

                                    </h4>

                                    <p class="profile-movie-meta">

                                        Đã lưu:
                                        <?php
                                        echo date(
                                            'd/m/Y',
                                            strtotime(
                                                $item['Thoigianluu']
                                            )
                                        );
                                        ?>

                                    </p>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="profile-empty-state">

                        <i class="fas fa-folder-open"></i>

                        <p>
                            Chưa có phim trong watchlist
                        </p>

                    </div>

                <?php endif; ?>

            </div>

            <!-- HISTORY -->
            <div class="profile-section-box">

                <div class="profile-section-header">

                    <h2 class="profile-section-title">

                        <i class="fas fa-history text-warning"></i>

                        Lịch sử xem

                    </h2>

                    <span class="profile-section-count">

                        <?php echo count($lichsu_data); ?>
                        tập

                    </span>

                </div>

                <?php if (!empty($lichsu_data)): ?>

                    <div class="profile-history-list">

                        <?php foreach ($lichsu_data as $item): ?>

                            <?php

                            $posterUrl =
                                !empty($item['poster_public_id'])
                                ? CloudinaryHelper::getImageUrl(
                                    $item['poster_public_id']
                                )
                                : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200';

                            ?>

                            <div class="profile-history-item">

                                <img
                                    src="<?php echo $posterUrl; ?>"
                                    alt="Poster"
                                    class="profile-history-thumb"
                                    loading="lazy"
                                    onerror="this.onerror=null;
                                    this.src='https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200';">

                                <div class="profile-history-info">

                                    <h4 class="profile-history-name">

                                        <?php
                                        echo htmlspecialchars(
                                            $item['Tenphim']
                                        );
                                        ?>

                                    </h4>

                                    <p>

                                        <span class="profile-ep-badge">

                                            <?php

                                            echo !empty($item['Tentapphim'])
                                                ? htmlspecialchars(
                                                    $item['Tentapphim']
                                                )
                                                : 'Tập ' .
                                                    $item['Sotapphim'];

                                            ?>

                                        </span>

                                    </p>

                                    <p class="profile-history-time">

                                        <i class="far fa-clock"></i>

                                        <?php

                                        echo date(
                                            'H:i - d/m/Y',
                                            strtotime(
                                                $item['Capnhatgannhat']
                                            )
                                        );

                                        ?>

                                    </p>

                                </div>

                                <a
                                    href="<?php echo _WEB_ROOT; ?>/ttcanhan/xoaLichSu/<?php echo $item['Malichsuxem']; ?>"
                                    class="profile-btn-remove-history">

                                    <i class="fas fa-times"></i>

                                </a>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="profile-empty-state">

                        <i class="fas fa-clock"></i>

                        <p>
                            Chưa có lịch sử xem
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<script>

const form =
    document.querySelector('.profile-data-form');

const saveBtn =
    document.getElementById('save-profile-btn');

const avatarInput =
    document.getElementById('avatar-upload');

const avatarPreview =
    document.getElementById('avatar-preview');

const formElements = form.querySelectorAll(
    'input[type="text"], ' +
    'input[type="email"], ' +
    'input[type="date"], ' +
    'select'
);

const initialValues = {};

formElements.forEach(el => {

    initialValues[el.name] = el.value;
});

function checkChanges(){

    let changed = false;

    formElements.forEach(el => {

        if(initialValues[el.name] !== el.value){

            changed = true;
        }
    });

    if(avatarInput.files.length > 0){

        changed = true;
    }

    saveBtn.disabled = !changed;
}

formElements.forEach(el => {

    el.addEventListener('input', checkChanges);

    el.addEventListener('change', checkChanges);
});

avatarInput.addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        avatarPreview.src =
            URL.createObjectURL(file);
    }

    checkChanges();
});

saveBtn.disabled = true;

</script>
