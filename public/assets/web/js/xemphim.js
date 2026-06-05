const player = new Plyr('#player', {
  // Các tùy chọn (options)
  title: 'Tiêu đề video của bạn',
  controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen'],
  autoplay: false,
  quality: { default: 576, options: [4320, 2880, 2160, 1440, 1080, 720, 576, 480, 360, 240] }
});
//Số lượt xem
const video = document.querySelector(".movie-player");

let daTinhView = false;

if (video) {

    video.addEventListener("timeupdate", function () {

        console.log(video.currentTime);

        if (video.currentTime >= 10 && !daTinhView) {

            daTinhView = true;

            console.log("Đã gọi tăng view");

        }

    });

}
/* Đánh giá */

const modal = document.getElementById("ratingModal");

document
.getElementById("openRatingModal")
.addEventListener("click", () => {

    modal.classList.add("show");

});

document
.getElementById("closeRatingModal")
.addEventListener("click", () => {

    modal.classList.remove("show");

});

window.addEventListener("click", e => {

    if(e.target === modal){

        modal.classList.remove("show");

    }

});

let selectedStar = 0;

const stars = document.querySelectorAll(".star");

stars.forEach(star => {

    star.addEventListener("click", () => {

        selectedStar = star.dataset.value;

        stars.forEach(s => {

            if(s.dataset.value <= selectedStar){

                s.classList.add("active");
                s.classList.replace(
                    "fa-regular",
                    "fa-solid"
                );

            }else{

                s.classList.remove("active");
                s.classList.replace(
                    "fa-solid",
                    "fa-regular"
                );

            }

        });

    });

});
/*lưu daatabase*/
document
.getElementById("submitRating")
.addEventListener("click", () => {

    if(selectedStar == 0){
        alert("Vui lòng chọn số sao");
        return;
    }

    const noidung =
        document.getElementById("ratingContent").value;

    const maphim =
        document.getElementById("movieId").value;

    fetch(
        "/LapTrinhWeb-WebXemPhim-Nhom5/XemPhimController/danhGia",
        {
            method: "POST",
            headers: {
                "Content-Type":
                "application/x-www-form-urlencoded"
            },
            body:
                "maphim=" + maphim +
                "&xephang=" + selectedStar +
                "&noidung=" + encodeURIComponent(noidung)
        }
    )
    .then(res => res.json())
    .then(data => {

        if(data.success){

            alert("Đánh giá thành công");

            location.reload();

        }else{

            alert("Có lỗi xảy ra");

        }

    })
    .catch(error => {

        console.log(error);

        alert("Không thể gửi đánh giá");

    });

});
/* =========================
   BÁO LỖI PHIM
========================= */

const reportModal = document.getElementById("reportModal");
const reportBtn = document.querySelector(".report-btn");
const closeReportBtn = document.getElementById("closeReportModal");
const submitReportBtn = document.getElementById("submitReport");

if (reportBtn) {
    reportBtn.addEventListener("click", () => {
        reportModal.classList.add("show");
    });
}

if (closeReportBtn) {
    closeReportBtn.addEventListener("click", () => {
        reportModal.classList.remove("show");
    });
}

/* Click ra ngoài để đóng */
window.addEventListener("click", (e) => {
    if (e.target === reportModal) {
        reportModal.classList.remove("show");
    }
});

if (submitReportBtn) {

    submitReportBtn.addEventListener("click", () => {

        const noidung =
            document.getElementById("reportContent").value.trim();

        const matapphim =
            document.getElementById("tapId").value;

        if (noidung === "") {
            alert("Vui lòng nhập nội dung lỗi");
            return;
        }

       fetch(
    "/LapTrinhWeb-WebXemPhim-Nhom5/XemPhimController/baoLoi",
    {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
            "matapphim=" + encodeURIComponent(matapphim) +
            "&noidung=" + encodeURIComponent(noidung)
    }
)
.then(response => response.json())
.then(result => {

    if(result.success){

        alert("Báo lỗi thành công");

        reportModal.classList.remove("show");

    }else{

        alert(result.message);

    }

})
.catch(error => {

    console.error(error);

    alert("Có lỗi xảy ra");

});
});
}
/*Thời gian xem phim*/
    setInterval(() => {

    if (!player.paused)
    {
        fetch(
            "/LapTrinhWeb-WebXemPhim-Nhom5/XemPhimController/capNhatTienDo",
            {
                method: "POST",
                headers: {
                    "Content-Type":
                    "application/x-www-form-urlencoded"
                },
                body:
                    "matap=" +
                    encodeURIComponent(MA_TAP) +
                    "&thoigian=" +
                    Math.floor(player.currentTime)
            }
        )
        .then(res => res.text())
        .then(data => console.log(data))
        .catch(err => console.log(err));
    }

}, 10000);