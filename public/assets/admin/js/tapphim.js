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

        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'fullscreen'],
        autoplay: true // Tự động phát khi mở modal (nếu trình duyệt cho phép)
    });

    // 4. Hiển thị Bootstrap Modal
    const modalElement = document.getElementById('preview-tap-modal');
    const previewTapModel = new bootstrap.Modal(modalElement);
    previewTapModel.show();

    // Sử dụng 'once: true' để lắng nghe sự kiện này duy nhất một lần cho mỗi lần mở
    modalElement.addEventListener('hidden.bs.modal', function () {
        if (previewPlayer) {
            previewPlayer.destroy();
            previewPlayer = null;
        }
        previewTapModalBody.innerHTML = ''; // Dọn sạch HTML bên trong
    }, { once: true });
}
// Xử lý xem trước video tập phim tải lên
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
                // Ẩn vùng chọn file đi
                zone.classList.add('d-none');
                // Hiển thị hộp preview lên
                previewBox.classList.remove('d-none');

                // Gán link tạm vào input chứa ảnh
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
function clearMedia(inputId, previewBoxId, zoneId) {
    document.getElementById(inputId).value = ""; // Xóa dữ liệu input file
    document.getElementById(previewBoxId).classList.add('d-none'); // Ẩn khung preview
    document.getElementById(zoneId).classList.remove('d-none'); // Hiện lại khung chọn ban đầu
}
handleFilePreviewAdvanced('input-tap-phim', 'preview-tap-phim-box', 'preview-tap-phim-target', 'zone-tap-phim', true);
// Xử lý bấm thêm tập phim
const btnThemTapPhim = document.getElementById('btn-them-tap-phim');
if(btnThemTapPhim){
    btnThemTapPhim.addEventListener('click', function(e){
        e.preventDefault();
        xoaLoiNhapLieu();
        const formThemPhim = document.getElementById("form-them-tap-phim");

        const formData = formThemPhim!=null?new FormData(formThemPhim):null;
        Swal.fire({
            title: 'Đang xử lý...',
            text: 'Vui lòng chờ trong giây lát',
            allowOutsideClick: false, // Ngăn người dùng tắt tắt bảng thông báo bằng cách bấm ra ngoài
            allowEscapeKey: false,    // Ngăn nhấn nút Esc để tắt
            didOpen: () => {
                Swal.showLoading();   // Kích hoạt hiệu ứng xoay tròn mặc định của SweetAlert2
            }
        });
        fetch(WEB_ROOT + "/admin/tapphim/themtapphim", {
            method: "POST", 
            body: formData
        })
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                Swal.fire({
                    title: data.message,
                    icon:"info"
                }).then(function(){
                    window.location.reload();
                })
            }else{
                Swal.fire({
                    title: data.message,
                    icon:"error"
                });
                baoLoiNhapLieu(data.errors);
            }  
        });

    })
}
function xoaLoiNhapLieu(){
    const errorSoTapPhim = document.getElementById('error-so-tap-phim');
    if(errorSoTapPhim){
        errorSoTapPhim.innerHTML = "";
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim');
    if(errorTenTapPhim){
        errorTenTapPhim.innerHTML = "";
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim');
    if(errorVideoTapPhim){
        errorVideoTapPhim.innerHTML = "";
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if(errorCheDoHienThi){
        errorCheDoHienThi.innerHTML = "";
    }
}
function baoLoiNhapLieu(data){
    const errorSoTapPhim = document.getElementById('error-so-tap-phim');
    if(errorSoTapPhim && data.so_tap_phim){
        errorSoTapPhim.innerHTML = data.so_tap_phim;
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim');
    if(errorTenTapPhim && data.ten_tap_phim){
        errorTenTapPhim.innerHTML = data.ten_tap_phim;
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim');
    if(errorVideoTapPhim && data.video_tap_phim){
        errorVideoTapPhim.innerHTML = data.video_tap_phim;
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if(errorCheDoHienThi && data.che_do_hien_thi){
        errorCheDoHienThi.innerHTML = data.che_do_hien_thi;
    }
}