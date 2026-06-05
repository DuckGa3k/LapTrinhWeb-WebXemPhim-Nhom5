// Xử lý xem cuộc trò chuyện
const btnViewComments = document.querySelectorAll(".btn-view-comment");
if (btnViewComments) {
    const myModal = new bootstrap.Modal(document.getElementById('cuoc-tro-chuyen-modal'));
    const modalContent = document.getElementById('cuocTroChuyenModalContent');

    btnViewComments.forEach(btnView => {
        btnView.addEventListener('click', function () {
            const mabinhluan = btnView.dataset.maBinhLuan; // Mã từ nút bấm ngoài danh sách
            
            modalContent.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted small mt-2 mb-0">Đang tải cuộc trò chuyện...</p>
                </div>
            `;
            myModal.show();

            fetch(WEB_ROOT + "/admin/binhluan/layCuocTroChuyen/" + mabinhluan)
            .then(response => response.json())
            .then(data => {
                if (data && data.binh_luan_cha) {
                    const cha = data.binh_luan_cha;
                    const conArr = data.binh_luan_con || [];
                    const maBiBaoCao = mabinhluan;

                    // KIỂM TRA: Nếu Bình luận Cha trùng mã bị báo cáo -> dùng nền đỏ nhạt, ngược lại dùng nền xám nhạt (bg-light)
                    const classBinhLuanCha = (cha.Mabinhluan == maBiBaoCao) ? 'bg-danger-subtle border-danger border-start border-4' : 'bg-light border-primary border-start border-4';

                    // 1. Dựng HTML cho bình luận gốc (Cha)
                    let htmlResult = `
                        <div class="conversation-context-wrapper p-1 text-start">
                            <div class="card border-0 ${classBinhLuanCha} mb-3 shadow-sm">
                                <div class="card-body p-3 rounded-end">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                                <i class="fa-solid fa-user small"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">${cha.Tenhienthi}</span>
                                                <small class="text-muted" style="font-size: 0.75rem;"><i class="fa-regular fa-clock me-1"></i>${cha.Ngaytao}</small>
                                            </div>
                                        </div>
                                        ${cha.Mabinhluan == maBiBaoCao 
                                            ? '<span class="badge bg-danger rounded-pill px-2 py-1" style="font-size: 0.7rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i>Bị báo cáo</span>' 
                                            : '<span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1" style="font-size: 0.7rem;">Bình luận gốc</span>'}
                                    </div>
                                    <p class="text-secondary mb-0 ps-1 py-1" style="font-size: 0.9rem; line-height: 1.5;">${cha.Noidung}</p>
                                </div>
                            </div>
                            
                            ${conArr.length > 0 ? '<div class="position-relative ms-4 my-2 border-start border-2 border-light" style="height: 15px;"></div>' : ''}
                            
                            <div class="reply-threads d-flex flex-column justify-content-start ms-5">
                    `;

                    // 2. Vòng lặp duyệt qua mảng các câu trả lời (Con)
                    conArr.forEach(con => {
                        // KIỂM TRA: Nếu một trong các Bình luận Con trùng mã bị báo cáo -> dùng nền đỏ nhạt, ngược lại giữ nền trắng thông thường
                        const classBinhLuanCon = (con.Mabinhluan == maBiBaoCao) ? 'bg-danger-subtle border border-danger rounded-3 p-2': 'bg-white border-bottom border-light';
                        htmlResult += `
                            <div class="card border-0 ${classBinhLuanCon} mb-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                                <i class="fa-solid fa-reply small"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold text-dark d-inline-block" style="font-size: 0.85rem;">${con.Tenhienthi}</span>
                                                <small class="text-muted ms-2" style="font-size: 0.7rem;">${con.Ngaytao}</small>
                                            </div>
                                        </div>
                                        ${con.Mabinhluan == maBiBaoCao 
                                            ? '<span class="badge bg-danger rounded-pill px-2 py-0.5" style="font-size: 0.65rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i>Bị báo cáo</span>' 
                                            : ''}
                                    </div>
                                    <p class="text-muted mb-0 ps-4" style="font-size: 0.85rem;">${con.Noidung}</p>
                                </div>
                            </div>
                        `;
                    });

                    htmlResult += `
                            </div>
                        </div>
                    `;

                    modalContent.innerHTML = htmlResult;

                } else {
                    modalContent.innerHTML = `
                        <div class="alert alert-warning my-2 text-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i> Không tìm thấy dữ liệu cuộc trò chuyện này.
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error("Lỗi AJAX:", error);
                modalContent.innerHTML = `
                    <div class="alert alert-danger my-2 text-center" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> Có lỗi xảy ra trong quá trình tải dữ liệu.
                    </div>
                `;
            });
        });
    });
}
// Cập nhật trạng thái báo cáo bình luận
const btnUpdateStatus = document.querySelectorAll('.btn-update-status');
console.log(btnUpdateStatus);
if(btnUpdateStatus.length > 0){
    btnUpdateStatus.forEach(button=>{
        button.addEventListener('click', function(){
            Swal.fire({
                title: "Bạn có chắc chắn muốn thay đổi trạng thái báo cáo bình luận?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy"
                }).then((result) => {
                if (result.isConfirmed) {
                    const maNguoiBaoCao = button.dataset.maNguoiBaoCao;
                    const maBinhLuan = button.dataset.maBinhLuan;
                    fetch(WEB_ROOT + "/admin/binhluan/capnhatbaoloi/" + maNguoiBaoCao + "/" + maBinhLuan)
                    .then(response=>response.json())
                    .then(data=>{
                        Swal.fire({
                            title: data.message,
                            icon: "info"
                        }).then(function(){
                            if(data.status){
                                window.location.reload();
                            }
                        })
                    })
                }
            });
        })
    })
}

// Ẩn bình luận bị báo cáo 
const btnHideComment = document.querySelectorAll(".btn-hide-comment");
if(btnHideComment){
    btnHideComment.forEach(btnHide=>{
        btnHide.addEventListener('click', function(){
            Swal.fire({
                title: "Bạn có chắc chắn muốn ẩn bình luận bị báo cáo?",
                text: "Các bình luận con của nó cũng sẽ bị ẩn",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy"
                }).then((result) => {
                if (result.isConfirmed) {
                    const maBinhLuan = btnHide.dataset.maBinhLuan;
                    console.log(maBinhLuan);
                    fetch(WEB_ROOT + "/admin/binhluan/anbinhluanbibaocao/" + maBinhLuan)
                    .then(response=>response.json())
                    .then(data=>{
                        Swal.fire({
                            title: data.message,
                            icon: "info"
                        }).then(function(){
                            if(data.status){
                                window.location.reload();
                            }
                        })
                    })
                }
            })
        })
    });
}

