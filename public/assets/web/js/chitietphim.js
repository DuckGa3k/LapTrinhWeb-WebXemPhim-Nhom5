// 1. Hiển thị thông báo Toast
function showToast(message) {
    const toast = document.getElementById("toast");
    if (!toast) return;
    
    toast.innerText = message;
    toast.classList.add("show");
    setTimeout(() => {
        toast.classList.remove("show");
    }, 2500);
}

// 2. Xử lý nút chia sẻ
const shareBtn = document.querySelector(".share-btn");
if (shareBtn) {
    shareBtn.addEventListener("click", (e) => {
        e.preventDefault(); 
        navigator.clipboard.writeText(window.location.href);
        showToast("Đã sao chép link!"); // Sửa từ alert sang showToast cho đẹp
    });
}

// 3. Xử lý chuyển đổi Tab (Tập phim / Gallery / Đề xuất) 
const tabs = document.querySelectorAll(".tab-btn");
const contents = document.querySelectorAll(".tab-content");

tabs.forEach(tab => {
    tab.addEventListener("click", () => {
        tabs.forEach(btn => btn.classList.remove("active"));
        contents.forEach(content => content.classList.remove("active"));

        tab.classList.add("active");
        const target = tab.dataset.tab;
        const activeContent = document.getElementById(target);
        if (activeContent) {
            activeContent.classList.add("active");
        }
    });
});

// 4. Xử lý ẩn/hiển thị Form phản hồi
document.querySelectorAll(".reply-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        const id = this.dataset.id;
        const form = document.getElementById("reply-form-" + id);
        
        if (form) {
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    });
});

// 5. Gửi bình luận cha
const submitCommentBtn = document.getElementById("submitComment");
if (submitCommentBtn) {
    submitCommentBtn.addEventListener("click", function() {
        const contentInput = document.getElementById("commentContent");
        const content = contentInput.value.trim();

        if (content === "") {
            alert("Nhập nội dung bình luận");
            return;
        }

        
        fetch(WEB_ROOT + "/ChiTietPhimController/themBinhLuan", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "noidung=" + encodeURIComponent(content) + "&maphim=" + encodeURIComponent(MA_PHIM)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast("Bình luận thành công!");
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showToast("Có lỗi xảy ra!");
            }
        })
        .catch(err => console.error("Lỗi:", err));
    });
}

// 6. Gửi phản hồi (Reply AJAX)
document.querySelectorAll(".send-reply-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        const form = this.closest(".reply-form");
        const input = form.querySelector(".reply-input");
        const content = input.value.trim();

        if (content === "") {
            showToast("Nhập nội dung phản hồi!");
            return;
        }

        const maCha = this.dataset.parent;

        
        fetch(WEB_ROOT + "/ChiTietPhimController/themReply", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "noidung=" + encodeURIComponent(content) 
                + "&maphim=" + encodeURIComponent(MA_PHIM) 
                + "&mabinhluancha=" + encodeURIComponent(maCha)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const html = `
                <div class="reply-item">
                    <div class="comment-avatar">
                        <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(data.ten)}&background=6366f1&color=fff">
                    </div>
                    <div class="comment-content">
                        <div class="comment-header">
                            <span class="comment-user">${data.ten}</span>
                            <span class="comment-time">${data.ngayTao}</span>
                        </div>
                        <div class="comment-text">${data.noiDung}</div>
                    </div>
                </div>`;

                const children = form.parentElement.querySelector(".comment-children");
                if (children) {
                    children.insertAdjacentHTML("beforeend", html);
                }

                input.value = "";
                form.style.display = "none";
                showToast("Đã phản hồi thành công!");
            } else {
                showToast("Có lỗi xảy ra!");
            }
        })
        .catch(error => {
            console.error("Lỗi:", error);
            showToast("Có lỗi xảy ra!");
        });
    });
});

// 7. Like bình luận
document.querySelectorAll(".like-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        const mabinhluan = this.dataset.id;

        
        fetch(WEB_ROOT + "/ChiTietPhimController/toggleLike", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "mabinhluan=" + mabinhluan
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                this.querySelector(".like-count").innerText = data.tong;
                this.classList.toggle("liked", data.liked);
            }
        });
    });
});
// 8. Ẩn hiện comment
document
.querySelectorAll(".toggle-replies-btn")
.forEach(btn => {

    btn.addEventListener("click", function () {

        const id = this.dataset.id;

        const box =
            document.getElementById(
                "children-" + id
            );

        if (!box) return;

        if (box.style.display === "none") {

            box.style.display = "block";

            this.innerText = "Ẩn phản hồi";

        } else {

            box.style.display = "none";

            const total =
                box.querySelectorAll(".reply-item").length;

            this.innerText =
                `Xem ${total} phản hồi`;
        }

    });

});
// 9. Thêm Watchlist
const watchlistBtn =
    document.querySelector(".watchlist-btn");

if(watchlistBtn)
{
    watchlistBtn.addEventListener(
        "click",
        function(e)
        {
            e.preventDefault();

            fetch(
                WEB_ROOT +
                "/ChiTietPhimController/themWatchlist",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":
                        "application/x-www-form-urlencoded"
                    },
                    body:
                        "maphim=" +
                        encodeURIComponent(MA_PHIM)
                }
            )
            .then(res => res.json())
            .then(data => {

                if(data.success)
                {
                    showToast(
                        "Đã thêm vào Watchlist!"
                    );
                }
                else
                {
                    showToast(
                        data.message
                    );
                }

            });
        }
    );
}
// 10. Thêm Yêu Thích
const favoriteBtn =
    document.querySelector(".favorite-btn");

if(favoriteBtn)
{
    favoriteBtn.addEventListener(
        "click",
        function(e)
        {
            e.preventDefault();

            fetch(
                WEB_ROOT +
                "/ChiTietPhimController/toggleYeuThich",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":
                        "application/x-www-form-urlencoded"
                    },
                    body:
                        "maphim=" +
                        encodeURIComponent(MA_PHIM)
                }
            )
            .then(res => res.json())
            .then(data => {

                if(data.success)
                {
                    if(data.action === "add")
                    {
                        favoriteBtn.classList.add("active");

                        showToast(
                            "Đã thêm vào yêu thích!"
                        );
                    }
                    else
                    {
                        favoriteBtn.classList.remove("active");

                        showToast(
                            "Đã xóa khỏi yêu thích!"
                        );
                    }
                }
                else
                {
                    showToast(data.message);
                }

            });
        }
    );
}