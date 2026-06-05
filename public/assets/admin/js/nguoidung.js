const btnUpdateStatus = document.querySelectorAll('.btn-update-status');
console.log(btnUpdateStatus);
if(btnUpdateStatus.length > 0){
    btnUpdateStatus.forEach(button=>{
        button.addEventListener('click', function(){
            Swal.fire({
                title: "Bạn có chắc chắn muốn thay đổi trạng thái tài khoản người dùng?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy"
                }).then((result) => {
                if (result.isConfirmed) {
                    const maNguoiDung = button.dataset.maNguoiDung;
                    fetch(WEB_ROOT + "/admin/nguoidung/capnhattrangthai/" + maNguoiDung)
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