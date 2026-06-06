document.querySelectorAll('.dropdown-menu').forEach(function (element) {
    element.addEventListener('click', function (e) {
        e.stopPropagation(); // Ngăn không cho đóng dropdown khi click chọn checkbox
    });
});

const checkboxes = document.querySelectorAll('.toggle-col');
console.log(checkboxes);
const table = document.getElementById('table-phim');
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        // Lấy chỉ số cột (index) từ thuộc tính value của checkbox
        const col = table.querySelectorAll(".table-phim-col-" + this.value);
        console.log(col);
        if(this.checked){
            col.forEach(item=>{
                item.classList.remove("d-none");
            })
        }else{
            col.forEach(item=>{
                item.classList.add("d-none");
            })
        }
    })
})
function hienThiGioiThieuPhim(col){
    console.log(col);
    const tenphim = col.dataset.tenPhim;
    const gioiThieu = col.dataset.gioiThieuPhim;
    const gioiThieuModalBody = document.getElementById('gioiThieuModalContent');
    const gioiThieuModalTitle = document.getElementById('gioiThieuModalTitle');
    gioiThieuModalTitle.innerHTML = "Giới thiệu phim " + tenphim;
    gioiThieuModalBody.innerHTML = gioiThieu;
    const gioiThieuModel = new bootstrap.Modal(document.getElementById('gioi-thieu-modal'));
    gioiThieuModel.show();
}

function kiemTraTinhKhaDungTaiNguyen(btnKiemTra){
    const modalElement = document.getElementById('kiemTraTaiNguyenModal');
    const myModal = new bootstrap.Modal(modalElement);
    
    document.getElementById('loadingScanner').classList.remove('d-none');
    document.getElementById('ketQuaKiemTraTaiNguyenTable').classList.add('d-none');
    document.getElementById('danhSachTainguyen').innerHTML = '';
    
    myModal.show();
    if(btnKiemTra){
        const maphim = btnKiemTra.dataset.maPhim;
        // console.log(maphim);
        fetch(WEB_ROOT + "/admin/phim/kiemTraTaiNguyenPhim/" + maphim)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            document.getElementById('loadingScanner').classList.add('d-none');
            let htmlRows = '';
            for(let i = 0; i < data.check_result.length; i++){
                // Xử lý cột hiển thị bản xem trước hoặc ảnh mặc định cho Image
                let previewHTML = data.check_result[i]['name'];
                // Xử lý cột trạng thái màu sắc (Link OK -> Xanh, Lỗi 404 -> Đỏ)
                let statusBadge = data.check_result[i]['status'] === 'Link OK' 
                    ? `<span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i>Link OK</span>`
                    : `<span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill"><i class="fa-solid fa-circle-xmark me-1"></i>Lỗi 404</span>`;

                let actionButton = '';
                if (data.check_result[i]['status'] === 'Link lỗi') {
                    actionButton = `<a href="${WEB_ROOT}/${data.check_result[i]['action']}" class="btn btn-sm btn-outline-danger fw-semibold px-3 rounded-pill">
                                        <i class="fa-solid fa-cloud-arrow-up me-1"></i>Upload lại
                                    </a>`;
                } else {
                    actionButton = `<span class="text-muted small"><i class="fa-solid fa-check text-success me-1"></i>Sẵn sàng</span>`;
                }

                // Cộng dồn dòng vào bảng
                htmlRows += `<tr>
                    <td>${previewHTML}</td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-center">${actionButton}</td>
                </tr>`;
            }

            // Đổ dữ liệu vào bảng và mở hiển thị
            document.getElementById('danhSachTainguyen').innerHTML = htmlRows;
            document.getElementById('ketQuaKiemTraTaiNguyenTable').classList.remove('d-none');
        })
    }
    

}