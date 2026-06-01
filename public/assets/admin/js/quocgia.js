//Xử lý bấm nút Thêm: Kiểm tra mã có tồn tại, tên có để trống, tên mới có bị trùng, 
const btnAdd = document.getElementById("btn-add");
if(btnAdd != null){
    btnAdd.addEventListener('click', function(){
        const input = document.getElementById('them-quoc-gia-data');
        if(input != null){
            const data = input.value;
            fetch(WEB_ROOT + "/admin/quocgia/themquocgia", {
                method: "POST", 
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    ten_quoc_gia: data
                })
            })
            .then(response => response.json())
            .then(data=>{
                console.log(data);
                const errorTenQuocGia = document.getElementById('error-ten-quoc-gia');
                if(data.status){
                    Swal.fire({
                        title:data.message,
                        icon:"info"
                    }).then(function(){
                        window.location.reload();
                    });
                }else{
                    if(errorTenQuocGia != null)
                        errorTenQuocGia.innerHTML = data.error_ten_quoc_gia;
                }
            });
        }
        
    })
}
//Xử lý bấm nút chỉnh sửa trong từ dropdown
const btnEdits = document.querySelectorAll('.btn-edit');
if(btnEdits!= null){
    btnEdits.forEach(button => {
        button.addEventListener('click', function(){
            const maQuocGia = this.getAttribute('data-ma-quoc-gia');
            const tenQuocGia = this.getAttribute('data-ten-quoc-gia');
            if(maQuocGia == null){
                return;
            }
            const editModel = new bootstrap.Modal(document.getElementById('edit-modal'));
            editModel.show();
            const editMaQuocGiaData = document.getElementById('edit-ma-quoc-gia-data');
            const editTenQuocGiaData = document.getElementById('edit-ten-quoc-gia-data');
            if(editMaQuocGiaData != null){
                editMaQuocGiaData.value = maQuocGia;
            }
            if(editMaQuocGiaData != null){
                editTenQuocGiaData.value = tenQuocGia;
            }
        });
    });
}
//Xử lý bấm nút Lưu sau khi sửa câu hỏi: Kiểm tra mã có tồn tại, tên có để trống, tên mới có bị trùng
const btnEditSave = document.getElementById("btn-edit-save");
if(btnEditSave != null){
    btnEditSave.addEventListener('click', function(){
        const editMaQuocGiaData = document.getElementById('edit-ma-quoc-gia-data');
        const editTenQuocGiaData = document.getElementById('edit-ten-quoc-gia-data');
        if(editMaQuocGiaData != null){
            maQuocGia = editMaQuocGiaData.value;
        }else{
            Swal.fire({
                title: "Không nhận được dữ liệu về mã quốc gia",
                icon: "error"
            })
            return;
        }
        if(editTenQuocGiaData != null){
            tenQuocGia = editTenQuocGiaData.value;
        }else{
             Swal.fire({
                title: "Không nhận được dữ liệu về tên quốc gia",
                icon: "error"
            })
             return;
        }
        fetch(WEB_ROOT + "/admin/quocgia/suaquocgia", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_quoc_gia: maQuocGia,
                ten_quoc_gia: tenQuocGia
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
            const maQuocGia = this.getAttribute('data-ma-quoc-gia');
            const tenQuocGia = this.getAttribute('data-ten-quoc-gia');
            const deleteModalBody = document.getElementById('deleteModalContent');
            if(maQuocGia == null){
                alert("Không nhận được dữ liệu về mã quốc gia");
                return;
            }
            deleteModalBody.innerHTML = "Bạn có chắc chắn muốn xóa quốc gia có mã " + maQuocGia + ": " + tenQuocGia;
            const deleteModel = new bootstrap.Modal(document.getElementById('delete-modal'));
            deleteModel.show();
            const btnDeleteComfirm = document.getElementById('btn-delete-confirm');
            if(btnDeleteComfirm != null)
                btnDeleteComfirm.dataset.id = maQuocGia;
        }); 
    });
}
const btnDeleteComfirm = document.getElementById('btn-delete-confirm');
if(btnDeleteComfirm != null){
    btnDeleteComfirm.addEventListener('click', function(){
        const maQuocGia = btnDeleteComfirm.getAttribute('data-id');
        fetch(WEB_ROOT + "/admin/quocgia/xoaquocgia", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_quoc_gia: maQuocGia,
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
    