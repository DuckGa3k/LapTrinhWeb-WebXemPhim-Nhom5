// Khai báo một biến toàn cục hoặc scoped để lưu trữ instance của Plyr
let previewPlayer = null;

function hienThiXemTruocTapPhim(button) {
    console.log(button);
    const link = button.dataset.videoLink;
    const previewTapModalBody = document.getElementById('previewTapModalContent');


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

    input.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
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
function clearMedia(inputId, previewBoxId, previewTargetId, zoneId) {
    document.getElementById(inputId).value = ""; // Xóa dữ liệu input file
    document.getElementById(previewTargetId).innerHTML = ""; //xóa video đang chạy trong khung preview 
    document.getElementById(previewBoxId).classList.add('d-none'); // Ẩn khung preview
    document.getElementById(zoneId).classList.remove('d-none'); // Hiện lại khung chọn ban đầu
}
handleFilePreviewAdvanced('input-tap-phim', 'preview-tap-phim-box', 'preview-tap-phim-target', 'zone-tap-phim', true);
handleFilePreviewAdvanced('input-tap-phim-edit', 'preview-tap-phim-box-edit', 'preview-tap-phim-target-edit', 'zone-tap-phim-edit', true);
// Xử lý bấm thêm tập phim
const btnThemTapPhim = document.getElementById('btn-them-tap-phim');
if (btnThemTapPhim) {
    btnThemTapPhim.addEventListener('click', function (e) {
        e.preventDefault();
        xoaLoiNhapLieu();
        const formThemPhim = document.getElementById("form-them-tap-phim");

        const formData = formThemPhim != null ? new FormData(formThemPhim) : null;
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
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.status) {
                    Swal.fire({
                        title: data.message,
                        icon: "info"
                    }).then(function () {
                        window.location.reload();
                    })
                } else {
                    Swal.fire({
                        title: data.message,
                        icon: "error"
                    });
                    baoLoiNhapLieu(data.errors);
                }
            });
    })
}
function xoaLoiNhapLieu() {
    const errorSoTapPhim = document.getElementById('error-so-tap-phim');
    if (errorSoTapPhim) {
        errorSoTapPhim.innerHTML = "";
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim');
    if (errorTenTapPhim) {
        errorTenTapPhim.innerHTML = "";
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim');
    if (errorVideoTapPhim) {
        errorVideoTapPhim.innerHTML = "";
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if (errorCheDoHienThi) {
        errorCheDoHienThi.innerHTML = "";
    }
}
function baoLoiNhapLieu(data) {
    const errorSoTapPhim = document.getElementById('error-so-tap-phim');
    if (errorSoTapPhim && data.so_tap_phim) {
        errorSoTapPhim.innerHTML = data.so_tap_phim;
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim');
    if (errorTenTapPhim && data.ten_tap_phim) {
        errorTenTapPhim.innerHTML = data.ten_tap_phim;
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim');
    if (errorVideoTapPhim && data.video_tap_phim) {
        errorVideoTapPhim.innerHTML = data.video_tap_phim;
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi');
    if (errorCheDoHienThi && data.che_do_hien_thi) {
        errorCheDoHienThi.innerHTML = data.che_do_hien_thi;
    }
}

// Xử lý sửa tập phim
let tapPhimPlayer = null;
const btnEdits = document.querySelectorAll('.btn-edit');
// console.log(btnEdits);
if (btnEdits) {
    btnEdits.forEach(btnEdit => {
        btnEdit.addEventListener('click', function () {
            const modalSuaTapPhim = document.getElementById('sua-tap-modal');
            const suaTapPhimModel = new bootstrap.Modal(modalSuaTapPhim);
            suaTapPhimModel.show();
            console.log(this.dataset);
            const formSuaTapPhim = document.getElementById('form-sua-tap-phim');
            if (formSuaTapPhim) {
                const maTapPhim = this.dataset.maTapPhim;
                const soTapPhim = this.dataset.soTapPhim;
                const tenTapPhim = this.dataset.tenTapPhim;
                const cheDoHienThi = this.dataset.cheDoHienThi;
                const videoTapPhim = this.dataset.videoTapPhim;
                document.getElementById('input-ma-tap-phim-edit').value = maTapPhim;
                document.getElementById('input-so-tap-phim-edit').value = soTapPhim;
                document.getElementById('input-ten-tap-phim-edit').value = tenTapPhim;
                document.getElementById('zone-tap-phim-edit').classList.add("d-none"); // đưa zone về mặc định là ẩn
                document.getElementById('preview-tap-phim-box-edit').classList.remove("d-none"); // đưa vùng hiển thị video về mặc định là hiện
                document.getElementById('preview-tap-phim-target-edit').innerHTML =
                    `<video controls class="w-100 h-100">
                        <source src="${videoTapPhim}" type="video/mp4">
                    </video>`;
                document.getElementById('select-che-do-hien-thi-edit').value = cheDoHienThi;
                modalSuaTapPhim.addEventListener('hidden.bs.modal', function () {
                    document.getElementById('preview-tap-phim-target-edit').innerHTML = ''; //xóa video đi khi tắt modal để đỡ chạy ngầm
                    xoaLoiNhapLieuSuaTapPhim(); // xóa các lỗi khi sửa tập phim khác
                    document.getElementById('input-tap-phim-edit').value = ""; // Xóa dữ liệu input file (trường hợp chọn sai file khi sửa tập này và chuyển qua sửa tập khác)
                })
            }
        })
    })
}
const btnSuaTapPhim = document.getElementById('btn-sua-tap-phim');
if (btnSuaTapPhim) {
    btnSuaTapPhim.addEventListener('click', function (e) {
        e.preventDefault();
        xoaLoiNhapLieuSuaTapPhim();
        const formSuaTapPhim = document.getElementById("form-sua-tap-phim");

        const formData = formSuaTapPhim != null ? new FormData(formSuaTapPhim) : null;
        Swal.fire({
            title: 'Đang xử lý...',
            text: 'Vui lòng chờ trong giây lát',
            allowOutsideClick: false, // Ngăn người dùng tắt tắt bảng thông báo bằng cách bấm ra ngoài
            allowEscapeKey: false,    // Ngăn nhấn nút Esc để tắt
            didOpen: () => {
                Swal.showLoading();   // Kích hoạt hiệu ứng xoay tròn mặc định của SweetAlert2
            }
        });
        fetch(WEB_ROOT + "/admin/tapphim/suatapphim", {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.status) {
                    Swal.fire({
                        title: data.message,
                        icon: "info"
                    }).then(function () {
                        window.location.reload();
                    })
                } else {
                    Swal.fire({
                        title: data.message,
                        icon: "error"
                    });
                    baoLoiNhapLieuSuaTapPhim(data.errors);
                }
            });
    })
}
function xoaLoiNhapLieuSuaTapPhim() {
    const errorMaTapPhim = document.getElementById('error-ma-tap-phim-edit');
    if (errorMaTapPhim) {
        errorMaTapPhim.innerHTML = "";
    }
    const errorSoTapPhim = document.getElementById('error-so-tap-phim-edit');
    if (errorSoTapPhim) {
        errorSoTapPhim.innerHTML = "";
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim-edit');
    if (errorTenTapPhim) {
        errorTenTapPhim.innerHTML = "";
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim-edit');
    if (errorVideoTapPhim) {
        errorVideoTapPhim.innerHTML = "";
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi-edit');
    if (errorCheDoHienThi) {
        errorCheDoHienThi.innerHTML = "";
    }
}
function baoLoiNhapLieuSuaTapPhim(data) {
    const errorMaTapPhim = document.getElementById('error-ma-tap-phim-edit');
    if (errorMaTapPhim && data.ma_tap_phim) {
        errorMaTapPhim.innerHTML = data.ma_tap_phim;
    }
    const errorSoTapPhim = document.getElementById('error-so-tap-phim-edit');
    if (errorSoTapPhim && data.so_tap_phim) {
        errorSoTapPhim.innerHTML = data.so_tap_phim;
    }
    const errorTenTapPhim = document.getElementById('error-ten-tap-phim-edit');
    if (errorTenTapPhim && data.ten_tap_phim) {
        errorTenTapPhim.innerHTML = data.ten_tap_phim;
    }
    const errorVideoTapPhim = document.getElementById('error-video-tap-phim-edit');
    if (errorVideoTapPhim && data.video_tap_phim) {
        errorVideoTapPhim.innerHTML = data.video_tap_phim;
    }
    const errorCheDoHienThi = document.getElementById('error-che-do-hien-thi-edit');
    if (errorCheDoHienThi && data.che_do_hien_thi) {
        errorCheDoHienThi.innerHTML = data.che_do_hien_thi;
    }
}

// Xử lý xóa tập phim
const btnXoaTapPhim = document.querySelectorAll('.btn-delete');
if (btnXoaTapPhim) {
    btnXoaTapPhim.forEach(btnDelete => {
        btnDelete.addEventListener('click', function () {
            const maTapPhim = btnDelete.dataset.maTapPhim;
            Swal.fire({
                title: `Bạn có chắc chắn muốn xóa tập phim có mã ${maTapPhim}?`,
                text: "Dữ liệu về báo lỗi tập phim và lịch sử xem cũng sẽ bị xóa mất!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy"
            }).then((result) => {
                if (result.isConfirmed) {
                    // console.log(maTapPhim);
                    Swal.fire({
                        title: 'Đang xử lý...',
                        text: 'Vui lòng chờ trong giây lát',
                        allowOutsideClick: false, // Ngăn người dùng tắt tắt bảng thông báo bằng cách bấm ra ngoài
                        allowEscapeKey: false,    // Ngăn nhấn nút Esc để tắt
                        didOpen: () => {
                            Swal.showLoading();   // Kích hoạt hiệu ứng xoay tròn mặc định của SweetAlert2
                        }
                    });
                    fetch(WEB_ROOT + "/admin/tapphim/xoatapphim/" + maTapPhim)
                        .then(response => response.json())
                        .then(data => {
                            console.log(data);
                            if (data.status) {
                                Swal.fire({
                                    title: data.message,
                                    icon: "info"
                                }).then(function () {
                                    window.location.reload();
                                })
                            } else {
                                Swal.fire({
                                    title: data.message,
                                    icon: "error"
                                });
                            }
                        });
                }
            })
        })
    })
}