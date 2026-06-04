//  /* Bắt đầu Script cho Header 
//     /* Tạo hiệu hiện và ẩn thanh điều hướng bên trái */
//     const sideNav = document.getElementById("side-nav");
//     const beBlur = document.getElementsByClassName("beBlur");
//     const iconHamburger = document.querySelector("#btn-burger img");
//     const btnBurger = document.getElementById("btn-burger");

//     function controlSideNav() {
//         // alert(getComputedStyle(sideNav).getPropertyValue("transform"));
//         //Nếu thuộc tính transform với giá trị khác translateX(0) thì tạo hiệu ứng di chuyển side nav vào
//         if (getComputedStyle(sideNav).getPropertyValue("transform") != "matrix(1, 0, 0, 1, 0, 0)") {
//             sideNav.style.transform = "translateX(0)"; //di chuyển sideNav vào màn hình
//             for (let i = 0; i < beBlur.length; i++) {
//                 beBlur[i].style.filter = "blur(3px)"; //tạo độ mờ cho class beBlur
//                 beBlur[i].style.pointerEvents = 'none'; //ngăn tương tác khi thanh điều hướng mở ra
//                 document.body.classList.add("overflow-hidden");
//             }
//         }
//     }
//     btnBurger.addEventListener("click", controlSideNav);
//     document.addEventListener("click", function(event) {
//         // Nếu sideNav đang hiển thị và ta click vào 1 vị trí trên màn hình nhưng vị trí đó
//         // không nằm trong sideNav thì đóng sideNav đi
//         if (getComputedStyle(sideNav).getPropertyValue("transform") == "matrix(1, 0, 0, 1, 0, 0)" &&
//             !sideNav.contains(event.target)) {
//             sideNav.style.transform = "translateX(-100%)";
//             for (let i = 0; i < beBlur.length; i++) {
//                 beBlur[i].style.filter = "blur(0)"; //loại bỏ độ mờ cho class beBlur
//                 beBlur[i].style.pointerEvents = 'auto'; //cho phép tương tác lại khi thanh điều hướng đóng
//                 document.body.classList.remove("overflow-hidden");
//             }
//         }
//     });

//     /* Tạo hiệu ứng xoay mũi tên xuống khi click vào Thể loại ở thanh điều hướng trên điện thoại*/
//     const sideNavTag = document.getElementById("side-nav-tag");
//     const arrowTag = document.querySelector("#side-nav-tag .arrow");
//     sideNavTag.addEventListener("click", function(event) {
//         if (getComputedStyle(arrowTag).getPropertyValue("transform") != "matrix(1, 0, 0, 1, 0, 0)") {
//             arrowTag.style.transform = "rotate(0)"
//         } else {
//             arrowTag.style.transform = "rotate(-90deg)"
//         }
//     });
//     /* Tạo hiệu ứng xoay mũi tên xuống khi click vào Xếp hạng ở thanh điều hướng trên điện thoại */
//     const sideNavRank = document.getElementById("side-nav-rank");
//     const arrowRank = document.querySelector("#side-nav-rank .arrow");
//     sideNavRank.addEventListener("click", function() {
//         if (getComputedStyle(arrowRank).getPropertyValue("transform") != "matrix(1, 0, 0, 1, 0, 0)") {
//             arrowRank.style.transform = "rotate(0)"
//         } else {
//             arrowRank.style.transform = "rotate(-90deg)"
//         }
//     });

//     /* Ngăn không cho item Xếp hạng chuyển hướng khi click vào */
//     const tag = document.querySelector("#tag > a");
//     tag.addEventListener("click", function(event) {
//         event.preventDefault();
//     })
//     const rank = document.querySelector("#rank > a");
//     rank.addEventListener("click", function(event) {
//         event.preventDefault();
//     })
//     /* Kết thúc Script cho Header */
    