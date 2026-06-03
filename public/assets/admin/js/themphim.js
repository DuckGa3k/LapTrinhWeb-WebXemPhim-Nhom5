// 1. Chống đóng Dropdown khi tích chọn Thể loại phim
document.querySelectorAll('.dropdown-menu-checkbox').forEach(function (element) {
    element.addEventListener('click', function (e) {
        e.stopPropagation();
    });
});

// 2. Logic Xem trước tệp tải lên (Client-side validation cơ bản & preview)
function handleFilePreviewAdvanced(inputId, previewBoxId, previewTargetId, zoneId, isVideo = false) {
    const input = document.getElementById(inputId);
    const previewBox = document.getElementById(previewBoxId);
    const previewTarget = document.getElementById(previewTargetId);
    const zone = document.getElementById(zoneId);

    input.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // 1. Ẩn vùng chọn file đi
                zone.classList.add('d-none');
                // 2. Hiển thị hộp preview lên
                previewBox.classList.remove('d-none');
                
                // 3. Đổ dữ liệu media vào bia bắn target
                if (!isVideo) {
                    previewTarget.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                } else {
                    previewTarget.innerHTML = `
                        <video controls class="w-100 h-100">
                            <source src="${e.target.result}" type="${file.type}">
                        </video>`;
                }
            }
            reader.readAsDataURL(file);
        }
    });
}

// Hàm bổ sung giúp người dùng bấm nút 'X' để xóa ảnh/video đã chọn và upload lại tệp khác
function clearMedia(inputId, previewBoxId, zoneId) {
    document.getElementById(inputId).value = ""; // Xóa dữ liệu input file
    document.getElementById(previewBoxId).classList.add('d-none'); // Ẩn khung preview
    document.getElementById(zoneId).classList.remove('d-none'); // Hiện lại khung chọn ban đầu
}

// Khởi chạy tính năng cho 3 vùng nhận dữ liệu
handleFilePreviewAdvanced('input-poster', 'preview-poster-box', 'preview-poster-target', 'zone-poster', false);
handleFilePreviewAdvanced('input-thumbnail', 'preview-thumbnail-box', 'preview-thumbnail-target', 'zone-thumbnail', false);
handleFilePreviewAdvanced('input-trailer', 'preview-trailer-box', 'preview-trailer-target', 'zone-trailer', true);