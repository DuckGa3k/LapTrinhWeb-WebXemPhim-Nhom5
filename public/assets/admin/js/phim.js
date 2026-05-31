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