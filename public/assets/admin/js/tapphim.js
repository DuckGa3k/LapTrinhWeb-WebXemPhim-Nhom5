// Khai báo một biến toàn cục hoặc scoped để lưu trữ instance của Plyr
let previewPlayer = null;

function hienThiXemTruocTapPhim(button) {
    console.log(button);
    const link = button.dataset.videoLink;
    const previewTapModalBody = document.getElementById('previewTapModalContent');
    
    // 1. Sửa lại HTML: Thêm dấu '>' bị thiếu ở thẻ <video>
    previewTapModalBody.innerHTML = `
        <div class="video-wrapper"> 
            <video id="player" playsinline controls>
                <source src="${link}" type="video/mp4" />
            </video>
        </div>`;
        
    // 2. Nếu trước đó đã có một instance Plyr đang chạy, hãy hủy nó để tránh rò rỉ bộ nhớ
    if (previewPlayer) {
        previewPlayer.destroy();
    }

    // 3. Khởi tạo Plyr mới cho thẻ #player vừa được thêm vào DOM
    previewPlayer = new Plyr('#player', {
        // Bạn có thể tùy chỉnh thêm các tính năng ở đây (ví dụ: tắt bớt nút không cần thiết)
        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'fullscreen'],
        autoplay: true // Tự động phát khi mở modal (nếu trình duyệt cho phép)
    });

    // 4. Hiển thị Bootstrap Modal
    const modalElement = document.getElementById('preview-tap-modal');
    const previewTapModel = new bootstrap.Modal(modalElement);
    previewTapModel.show();

    // 5. GIẢI QUYẾT LỖI VIDEO CHẠY NGẦM: Lắng nghe sự kiện ẩn modal để xóa player
    // Sử dụng 'once: true' để lắng nghe sự kiện này duy nhất một lần cho mỗi lần mở
    modalElement.addEventListener('hidden.bs.modal', function () {
        if (previewPlayer) {
            previewPlayer.destroy();
            previewPlayer = null;
        }
        previewTapModalBody.innerHTML = ''; // Dọn sạch HTML bên trong
    }, { once: true });
}