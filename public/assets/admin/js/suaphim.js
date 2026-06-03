// 1. Chống đóng Dropdown khi tích chọn Thể loại phim
document.querySelectorAll('.dropdown-menu-checkbox').forEach(function (element) {
    element.addEventListener('click', function (e) {
        e.stopPropagation();
    });
});

// 2. Logic Xem trước tệp tải lên (preview)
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

// Xử lý bấm nút Lưu thông tin
const btnSave = document.getElementById('btn-save');
if(btnSave){
    btnSave.addEventListener('click', function(e){
        e.preventDefault();
        xoaLoiNhapLieu();
        const formSuaPhim = document.getElementById("form-sua-phim");

        const formData = formSuaPhim!=null?new FormData(formSuaPhim):null;
        Swal.fire({
            title: 'Đang xử lý...',
            text: 'Vui lòng chờ trong giây lát',
            allowOutsideClick: false, // Ngăn người dùng tắt tắt bảng thông báo bằng cách bấm ra ngoài
            allowEscapeKey: false,    // Ngăn nhấn nút Esc để tắt
            didOpen: () => {
                Swal.showLoading();   // Kích hoạt hiệu ứng xoay tròn mặc định của SweetAlert2
            }
        });
        fetch(WEB_ROOT + "/admin/phim/postSuaPhim", {
            method: "POST", 
            body: formData
        })
        .then(response=> response.json())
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
                if(data.errors.ma_phim){
                    Swal.fire({
                        title: data.errors.ma_phim,
                        icon:"error"
                    });
                }else{
                    Swal.fire({
                        title: data.message,
                        icon:"error"
                    });
                }
                
                baoLoiNhapLieu(data.errors);
            }  
        })
    })
}
function xoaLoiNhapLieu(){
    const errorTenPhim = document.getElementById('error-ten-phim');
    if(errorTenPhim){
        errorTenPhim.innerHTML = "";
    }

    const errorTenKhac = document.getElementById('error-ten-khac');
    if(errorTenKhac){
        errorTenKhac.innerHTML = "";
    }

    const errorGioiThieu = document.getElementById('error-gioi-thieu');
    if(errorGioiThieu){
        errorGioiThieu.innerHTML = "";
    }

    const errorQuocGia = document.getElementById('error-quoc-gia');
    if(errorQuocGia){
        errorQuocGia.innerHTML = "";
    }

    const errorNamSanXuat = document.getElementById('error-nam-san-xuat');
    if(errorNamSanXuat){
        errorNamSanXuat.innerHTML = "";
    }

    const errorThoiLuong = document.getElementById('error-thoi-luong');
    if(errorThoiLuong){
        errorThoiLuong.innerHTML = "";
    }

    const errorTheLoai = document.getElementById('error-the-loai');
    if(errorTheLoai){
        errorTheLoai.innerHTML = "";
    }

    const errorDangPhim = document.getElementById('error-dang-phim');
    if(errorDangPhim){
        errorDangPhim.innerHTML = "";
    }

    const errorSoTapDuKiem = document.getElementById('error-so-tap-du-kien');
    if(errorSoTapDuKiem){
        errorSoTapDuKiem.innerHTML = "";
    }

    const errorTrangThai = document.getElementById('error-trang-thai');
    if(errorTrangThai){
        errorTrangThai.innerHTML = "";
    }

    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if(errorCheDoHienThi){
        errorCheDoHienThi.innerHTML = "";
    }

    const errorDiemIMDb = document.getElementById('error-diem-imdb');
    if(errorDiemIMDb){
        errorDiemIMDb.innerHTML = "";
    }

    const errorPosterPhim = document.getElementById('error-poster-phim');
    if(errorPosterPhim){
        errorPosterPhim.innerHTML = "";
    }

    const errorThumbnailPhim = document.getElementById('error-thumbnail-phim');
    if(errorThumbnailPhim){
        errorThumbnailPhim.innerHTML = "";
    }

    const errorTrailerlPhim = document.getElementById('error-trailer-phim');
    if(errorTrailerlPhim){
        errorTrailerlPhim.innerHTML = "";
    }
}
function baoLoiNhapLieu(data){
    const errorTenPhim = document.getElementById('error-ten-phim');
    if(errorTenPhim && data.ten_phim){
        errorTenPhim.innerHTML = data.ten_phim;
    }

    const errorTenKhac = document.getElementById('error-ten-khac');
    if(errorTenKhac && data.ten_khac){
        errorTenKhac.innerHTML = data.ten_khac;
    }

    const errorGioiThieu = document.getElementById('error-gioi-thieu');
    if(errorGioiThieu && data.gioi_thieu){
        errorGioiThieu.innerHTML = data.gioi_thieu;
    }

    const errorQuocGia = document.getElementById('error-quoc-gia');
    if(errorQuocGia && data.quoc_gia){
        errorQuocGia.innerHTML = data.quoc_gia;
    }

    const errorNamSanXuat = document.getElementById('error-nam-san-xuat');
    if(errorNamSanXuat && data.nam_san_xuat){
        errorNamSanXuat.innerHTML = data.nam_san_xuat;
    }

    const errorThoiLuong = document.getElementById('error-thoi-luong');
    if(errorThoiLuong && data.thoi_luong){
        errorThoiLuong.innerHTML = data.thoi_luong;
    }

    const errorTheLoai = document.getElementById('error-the-loai');
    if(errorTheLoai && data.the_loai){
        errorTheLoai.innerHTML = data.the_loai;
    }

    const errorDangPhim = document.getElementById('error-dang-phim');
    if(errorDangPhim && data.dang_phim){
        errorDangPhim.innerHTML = data.dang_phim;
    }

    const errorSoTapDuKiem = document.getElementById('error-so-tap-du-kien');
    if(errorSoTapDuKiem && data.so_tap_du_kien){
        errorSoTapDuKiem.innerHTML = data.so_tap_du_kien;
    }

    const errorTrangThai = document.getElementById('error-trang-thai');
    if(errorTrangThai && data.trang_thai){
        errorTrangThai.innerHTML = data.trang_thai;
    }

    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if(errorCheDoHienThi && data.che_do_hien_thi){
        errorCheDoHienThi.innerHTML = data.che_do_hien_thi;
    }

    const errorDiemIMDb = document.getElementById('error-diem-imdb');
    if(errorDiemIMDb && data.diem_imdb){
        errorDiemIMDb.innerHTML = data.diem_imdb;
    }

    const errorPosterPhim = document.getElementById('error-poster-phim');
    if(errorPosterPhim && data.poster_phim){
        errorPosterPhim.innerHTML = data.poster_phim;
    }

    const errorThumbnailPhim = document.getElementById('error-thumbnail-phim');
    if(errorThumbnailPhim && data.thumbnail_phim){
        errorThumbnailPhim.innerHTML = data.thumbnail_phim;
    }

    const errorTrailerlPhim = document.getElementById('error-trailer-phim');
    if(errorTrailerlPhim && data.trailer_phim){
        errorTrailerlPhim.innerHTML = data.trailer_phim;
    }
}