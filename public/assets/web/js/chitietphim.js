
const tabs = document.querySelectorAll(".tab-btn");
const contents = document.querySelectorAll(".tab-content");

tabs.forEach(tab => {

    tab.addEventListener("click", () => {

        tabs.forEach(btn => {
            btn.classList.remove("active");
        });

        contents.forEach(content => {
            content.classList.remove("active");
        });

        tab.classList.add("active");

        const target = tab.dataset.tab;

        const activeContent = document.getElementById(target);

        if (activeContent) {
            activeContent.classList.add("active");
        }

    });

});
// Nút share
const shareBtn = document.querySelector(".share-btn");

    shareBtn.addEventListener("click", () => {

        navigator.clipboard.writeText(window.location.href);

        alert("Đã sao chép link!");

    });
