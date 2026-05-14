const player = new Plyr('#player', {
  // Các tùy chọn (options)
  title: 'Tiêu đề video của bạn',
  controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen'],
  autoplay: false,
  quality: { default: 576, options: [4320, 2880, 2160, 1440, 1080, 720, 576, 480, 360, 240] }
});
//Nút share
    const shareBtn = document.querySelector(".share-btn");

    shareBtn.addEventListener("click", () => {

        navigator.clipboard.writeText(window.location.href);

        alert("Đã sao chép link!");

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
