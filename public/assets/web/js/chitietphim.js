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

               const children =
    form.parentElement.querySelector(
        ".comment-children"
    );

if (children)
{
    children.insertAdjacentHTML(
        "beforeend",
        html
    );

    children.style.display = "block";

    const total =
        children.querySelectorAll(
            ".reply-item"
        ).length;

    const toggleBtn =
        document.querySelector(
            '.toggle-replies-btn[data-id="' +
            maCha +
            '"]'
        );

    if(toggleBtn)
    {
        toggleBtn.innerHTML =
        `
        <i class="fas fa-chevron-down"></i>
        <span class="toggle-text">
            Xem ${total} phản hồi
        </span>
        `;
    }
}

                input.value = "";
                form.style.display = "none";
                showToast("Đã phản hồi thành công!");
                const countEl =
    document.getElementById(
        "comment-count"
    );

if(countEl)
{
    countEl.textContent =
        parseInt(
            countEl.textContent
        ) + 1;
}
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
// 11. mở menu ...
document.addEventListener("click", function(e)
{
    const btn =
        e.target.closest(".comment-menu-btn");

    document
        .querySelectorAll(".comment-dropdown")
        .forEach(menu =>
            menu.classList.remove("show")
        );

    if(btn)
    {
        e.stopPropagation();

        btn.nextElementSibling
            .classList.add("show");
    }
});
// 12 . Xóa bình luận
document.addEventListener(
    "click",
    function(e)
    {
        const deleteBtn =
            e.target.closest(
                ".delete-comment-btn"
            );

        if(!deleteBtn) return;

        e.stopPropagation();

        if(
            !confirm(
                "Bạn có chắc muốn xóa bình luận này?"
            )
        )
        {
            return;
        }

        const maBinhLuan =
            deleteBtn.dataset.id;

        fetch(
            WEB_ROOT +
            "/ChiTietPhimController/xoaBinhLuan",
            {
                method: "POST",
                headers: {
                    "Content-Type":
                    "application/x-www-form-urlencoded"
                },
                body:
                    "mabinhluan=" +
                    encodeURIComponent(
                        maBinhLuan
                    )
            }
        )
        .then(res => res.text())
        .then(data => {

            console.log(data);

            let result;

            try
            {
                result =
                    JSON.parse(data);
            }
            catch(error)
            {
                console.log(
                    "Response lỗi:",
                    data
                );

                showToast(
                    "Có lỗi xảy ra!"
                );

                return;
            }

            if(result.success)
            {
                const replyItem =
                    deleteBtn.closest(
                        ".reply-item"
                    );

                const commentItem =
                    deleteBtn.closest(
                        ".comment-item"
                    );

                if(replyItem)
                {
                    replyItem.remove();
                }
                else if(commentItem)
                {
                    commentItem.remove();
                }

                const countEl =
                    document.getElementById(
                        "comment-count"
                    );

                if(countEl)
                {
                    countEl.textContent =
                        Math.max(
                            0,
                            parseInt(
                                countEl.textContent
                            ) - 1
                        );
                }

                showToast(
                    "Đã xóa bình luận!"
                );
            }
            else
            {
                showToast(
                    result.message ||
                    "Xóa thất bại!"
                );
            }

        })
        .catch(error => {

            console.log(error);

            showToast(
                "Có lỗi xảy ra!"
            );

        });
    }
);
// 13. Sửa bình luận
document.addEventListener("click", function(e)
{
    const editBtn =
        e.target.closest(
            ".edit-comment-btn"
        );

    if(!editBtn) return;

    const commentItem =
        editBtn.closest(
            ".comment-content"
        );

    const textDiv =
        commentItem.querySelector(
            ".comment-text"
        );

    const oldContent =
        textDiv.innerText.trim();

    textDiv.innerHTML =
    `
    <textarea
        class="edit-comment-input"
        rows="3">${oldContent}</textarea>

    <div class="edit-actions">
        <button
            class="save-comment-btn"
            data-id="${editBtn.dataset.id}">
            Lưu
        </button>

        <button
            class="cancel-edit-btn">
            Hủy
        </button>
    </div>
    `;
});
document.addEventListener(
    "click",
    function(e)
{
    const cancelBtn =
        e.target.closest(
            ".cancel-edit-btn"
        );

    if(!cancelBtn) return;

    location.reload();
});
document.addEventListener(
    "click",
    function(e)
{
    const saveBtn =
        e.target.closest(
            ".save-comment-btn"
        );

    if(!saveBtn) return;

    const wrapper =
        saveBtn.closest(
            ".comment-text"
        );

    const content =
        wrapper.querySelector(
            ".edit-comment-input"
        ).value.trim();

    if(content === "")
    {
        showToast(
            "Nội dung không được để trống"
        );
        return;
    }

    fetch(
        WEB_ROOT +
        "/ChiTietPhimController/suaBinhLuan",
        {
            method:"POST",
            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },
            body:
                "mabinhluan=" +
                encodeURIComponent(
                    saveBtn.dataset.id
                )
                +
                "&noidung=" +
                encodeURIComponent(
                    content
                )
        }
    )
    .then(res => res.json())
    .then(data =>
    {
        if(data.success)
        {
            wrapper.innerHTML =
                content;

            showToast(
                "Đã cập nhật bình luận!"
            );
        }
    });
});
// 14. Báo cáo bình luận
let reportCommentId = null;

document.addEventListener(
    "click",
    function(e)
{
    const btn =
        e.target.closest(
            ".report-comment-btn"
        );

    if(!btn) return;

    reportCommentId =
        btn.dataset.id;

    document
        .getElementById(
            "reportCommentModal"
        )
        .classList.add(
            "active"
        );
});
document
.querySelector(
    ".close-report-modal"
)
.addEventListener(
    "click",
    function()
{
    document
    .getElementById(
        "reportCommentModal"
    )
    .classList.remove(
        "active"
    );
});
document
.getElementById(
    "submitReportComment"
)
.addEventListener(
    "click",
    function()
{
    const content =
        document
        .getElementById(
            "reportCommentContent"
        )
        .value
        .trim();

    if(content === "")
    {
        showToast(
            "Nhập lý do báo cáo"
        );
        return;
    }

    fetch(
        WEB_ROOT +
        "/ChiTietPhimController/baoCaoBinhLuan",
        {
            method:"POST",
            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },
            body:
                "mabinhluan="
                + reportCommentId
                + "&noidung="
                + encodeURIComponent(
                    content
                )
        }
    )
    .then(res => res.json())
    .then(data =>
    {
        if(data.success)
        {
            showToast(
                "Đã gửi báo cáo"
            );

            document
            .getElementById(
                "reportCommentModal"
            )
            .classList.remove(
                "active"
            );

            document
            .getElementById(
                "reportCommentContent"
            )
            .value = "";
        }
    });
});