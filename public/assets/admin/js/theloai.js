//Xử lý bấm nút Thêm: Kiểm tra mã có tồn tại, tên có để trống, tên mới có bị trùng, 
const btnAdd = document.getElementById("btn-add");
if(btnAdd != null){
    btnAdd.addEventListener('click', function(){
        const input = document.getElementById('them-the-loai-data');
        if(input != null){
            const data = input.value;
            fetch(WEB_ROOT + "/admin/theloai/themtheloai", {
                method: "POST", 
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    ten_the_loai: data
                })
            })
            .then(response => response.json())
            .then(data=>{
                console.log(data);
                const errorTenTheLoai = document.getElementById('error-ten-the-loai');
                if(data.status){
                    Swal.fire({
                        title:data.message,
                        icon:"info"
                    }).then(function(){
                        window.location.reload();
                    });
                }else{
                    if(errorTenTheLoai != null)
                        errorTenTheLoai.innerHTML = data.error_ten_the_loai;
                }
            });
        }
        
    })
}
//Xử lý bấm nút chỉnh sửa trong từ dropdown: lấy thông tin về câu hỏi theo mã
const btnEdits = document.querySelectorAll('.btn-edit');
if(btnEdits!= null){
    btnEdits.forEach(button => {
        button.addEventListener('click', function(){
            const maTheLoai = this.getAttribute('data-ma-the-loai');
            const tenTheLoai = this.getAttribute('data-ten-the-loai');
            if(maTheLoai == null){
                return;
            }
            const editModel = new bootstrap.Modal(document.getElementById('edit-modal'));
            editModel.show();
            const editMaTheLoaiData = document.getElementById('edit-ma-the-loai-data');
            const editTenTheLoaiData = document.getElementById('edit-ten-the-loai-data');
            if(editMaTheLoaiData != null){
                editMaTheLoaiData.value = maTheLoai;
            }
            if(editMaTheLoaiData != null){
                editTenTheLoaiData.value = tenTheLoai;
            }
        });
    });
}
//Xử lý bấm nút Lưu sau khi sửa câu hỏi: Kiểm tra mã có tồn tại, tên có để trống, tên mới có bị trùng
const btnEditSave = document.getElementById("btn-edit-save");
if(btnEditSave != null){
    btnEditSave.addEventListener('click', function(){
        const editMaTheLoaiData = document.getElementById('edit-ma-the-loai-data');
        const editTenTheLoaiData = document.getElementById('edit-ten-the-loai-data');
        if(editMaTheLoaiData != null){
            maTheLoai = editMaTheLoaiData.value;
        }else{
            Swal.fire({
                title: "Không nhận được dữ liệu về mã thể loại",
                icon: "error"
            })
            return;
        }
        if(editTenTheLoaiData != null){
            tenTheLoai = editTenTheLoaiData.value;
        }else{
             Swal.fire({
                title: "Không nhận được dữ liệu về tên thể loại",
                icon: "error"
            })
             return;
        }
        fetch(WEB_ROOT + "/admin/theloai/suatheloai", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_the_loai: maTheLoai,
                ten_the_loai: tenTheLoai
            })
        })
        .then(response => response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                Swal.fire({
                    title: data.message,
                    icon: "info"
                }).then(function(){
                    window.location.reload();
                })
            }else{
                Swal.fire({
                    title: data.message,
                    icon: "error"
                })
            }
        });
    })
}
//Xử lý bấm nút Xóa: Kiểm tra mã có tồn tại, thể loại có đang được sử dụng
const btnDeletes = document.querySelectorAll('.btn-delete');
if(btnDeletes!= null){
    btnDeletes.forEach(button => {
        button.addEventListener('click', function(){
            const maTheLoai = this.getAttribute('data-ma-the-loai');
            const tenTheLoai = this.getAttribute('data-ten-the-loai');
            const deleteModalBody = document.getElementById('deleteModalContent');
            if(maTheLoai == null){
                alert("Không nhận được dữ liệu về mã thể loại");
                return;
            }
            deleteModalBody.innerHTML = "Bạn có chắc chắn muốn xóa thể loại có mã " + maTheLoai + ": " + tenTheLoai;
            const deleteModel = new bootstrap.Modal(document.getElementById('delete-modal'));
            deleteModel.show();
            const btnDeleteComfirm = document.getElementById('btn-delete-confirm');
            if(btnDeleteComfirm != null)
                btnDeleteComfirm.dataset.id = maTheLoai;
        }); 
    });
}
const btnDeleteComfirm = document.getElementById('btn-delete-confirm');
if(btnDeleteComfirm != null){
    btnDeleteComfirm.addEventListener('click', function(){
        const maTheLoai = btnDeleteComfirm.getAttribute('data-id');
        fetch(WEB_ROOT + "/admin/theloai/xoatheloai", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_the_loai: maTheLoai,
            })
        })
        .then(response => response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                Swal.fire({
                    title: data.message,
                    icon: "info"
                }).then(function(){
                    window.location.reload();
                })
            }else{
                Swal.fire({
                    title: data.message,
                    icon: "error"
                })
            }
        });
    })
}
    