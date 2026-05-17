<?php
/* ĐẶT CODE Ở ĐẦU FILE VIEW ĐỂ HỨNG BIẾN THEO CHUẨN EXTRACT CỦA LAYOUT */
// Biến được giải nén trực tiếp từ $sub_content truyền vào hàm render ở dòng 31 của layout
$user_data = $user ?? [];
$watchlist_data = $watchlist ?? [];
$lichsu_data = $lichsu ?? [];

// Xử lý ảnh Avatar mặc định
$avatarUrl = !empty($user_data['Avatar']) ? $user_data['Avatar'] : 'https://res.cloudinary.com/demo/image/upload/v1312461204/sample.jpg';
?>

<div class="profile-main-container">
    <div class="profile-layout-grid">
        
        <div class="profile-sidebar-wrapper">
            <div class="profile-info-card">
                <form action="<?php echo _WEB_ROOT; ?>/ttcanhan/update" method="POST" enctype="multipart/form-data" class="profile-data-form">
                    
                    <div class="profile-avatar-container">
                        <img src="<?php echo $avatarUrl; ?>" alt="Avatar" id="avatar-preview" class="profile-user-avatar">
                        <label for="avatar-upload" class="profile-upload-badge">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" id="avatar-upload" name="avatar" accept="image/*" style="display: none;">
                    </div>
                    
                    <h3 class="profile-user-name"><?php echo htmlspecialchars($user_data['Tenhienthi'] ?? 'Thành viên'); ?></h3>
                    <p class="profile-user-status"><span class="profile-role-tag"><?php echo htmlspecialchars($user_data['Vaitro'] ?? 'Thành viên'); ?></span></p>
                    
                    <div class="profile-form-grid">
                        <div class="profile-input-group">
                            <label>Tên hiển thị</label>
                            <input type="text" name="tenhienthi" value="<?php echo htmlspecialchars($user_data['Tenhienthi'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="profile-input-group">
                            <label>Email liên hệ</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['Email'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="profile-input-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="sdt" value="<?php echo htmlspecialchars($user_data['SDT'] ?? ''); ?>">
                        </div>
                        
                        <div class="profile-input-group">
                            <label>Giới tính</label>
                            <select name="gioitinh">
                                <option value="Nam" <?php echo ($user_data['Gioitinh'] ?? '') === 'Nam' ? 'selected' : ''; ?>>Nam</option>
                                <option value="Nữ" <?php echo ($user_data['Gioitinh'] ?? '') === 'Nữ' ? 'selected' : ''; ?>>Nữ</option>
                                <option value="Khác" <?php echo ($user_data['Gioitinh'] ?? '') === 'Khác' ? 'selected' : ''; ?>>Khác</option>
                            </select>
                        </div>
                        
                        <div class="profile-input-group profile-group-full">
                            <label>Ngày sinh</label>
                            <input type="date" name="ngaysinh" value="<?php echo htmlspecialchars($user_data['Ngaysinh'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="profile-btn-submit"><i class="fas fa-save"></i> Lưu thông tin</button>
                </form>
            </div>
        </div>

        <div class="profile-content-wrapper">
            
            <div class="profile-section-box">
                <div class="profile-section-header">
                    <h2 class="profile-section-title"><i class="fas fa-bookmark text-danger"></i> Phim tủ của tôi</h2>
                    <span class="profile-section-count"><?php echo count($watchlist_data); ?> phim</span>
                </div>
                
                <?php if (!empty($watchlist_data)): ?>
                    <div class="profile-movie-grid">
                        <?php foreach ($watchlist_data as $item): ?>
                            <div class="profile-movie-card">
                                <div class="profile-card-thumb">
                                    <img src="https://res.cloudinary.com/demo/image/upload/<?php echo htmlspecialchars($item['poster_public_id']); ?>.jpg" 
                                         onerror="this.src='https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500'" alt="Poster">
                                    <div class="profile-card-overlay">
                                        <a href="<?php echo _WEB_ROOT; ?>/chitietphim/<?php echo $item['Maphim']; ?>" class="profile-btn-play"><i class="fas fa-play"></i></a>
                                        <a href="<?php echo _WEB_ROOT; ?>/ttcanhan/xoaWatchlist/<?php echo $item['Maphim']; ?>" class="profile-btn-delete-item" title="Xóa khỏi danh sách">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="profile-card-info">
                                    <h4 class="profile-movie-title"><?php echo htmlspecialchars($item['Tenphim']); ?></h4>
                                    <p class="profile-movie-meta">Lưu lúc: <?php echo date('d/m/Y', strtotime($item['Thoigianluu'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="profile-empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Danh sách phim trống. Hãy cày phim và bấm "Lưu phim" ngay nhé bro!</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="profile-section-box">
                <div class="profile-section-header">
                    <h2 class="profile-section-title"><i class="fas fa-history text-warning"></i> Lịch sử xem gần đây</h2>
                    <span class="profile-section-count"><?php echo count($lichsu_data); ?> tập</span>
                </div>
                
                <?php if (!empty($lichsu_data)): ?>
                    <div class="profile-history-list">
                        <?php foreach ($lichsu_data as $item): ?>
                            <div class="profile-history-item">
                                <img src="https://res.cloudinary.com/demo/image/upload/<?php echo htmlspecialchars($item['poster_public_id']); ?>.jpg" 
                                     onerror="this.src='https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=100'" alt="Poster" class="profile-history-thumb">
                                <div class="profile-history-info">
                                    <h4 class="profile-history-name"><?php echo htmlspecialchars($item['Tenphim']); ?></h4>
                                    <p class="profile-history-episode">
                                        <span class="profile-ep-badge"><?php echo !empty($item['Tentapphim']) ? htmlspecialchars($item['Tentapphim']) : 'Tập ' . $item['Sotapphim']; ?></span>
                                    </p>
                                    <p class="profile-history-time"><i class="far fa-clock"></i> Xem lúc: <?php echo date('H:i - d/m/Y', strtotime($item['Capnhatgannhat'])); ?></p>
                                </div>
                                <a href="<?php echo _WEB_ROOT; ?>/ttcanhan/xoaLichSu/<?php echo $item['Malichsuxem']; ?>" class="profile-btn-remove-history" title="Xóa dòng này">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="profile-empty-state">
                        <i class="fas fa-clock"></i>
                        <p>Bro chưa xem bộ phim nào cả. Hãy chọn một bộ phim để thưởng thức ngay!</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('avatar-upload').addEventListener('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>
