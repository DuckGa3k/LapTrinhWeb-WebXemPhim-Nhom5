// Tạo biểu đồ cho top 5 phim có lượt xem nhiều nhất theo tháng, năm, toàn thời gian
const bieuDoCotTop5PhimTheoLuoXem = document.getElementById('bieu-do-cot-top-5-phim').getContext('2d');
let bieuDoCotTop5; //dùng để cập nhật biểu đồ mỗi lần chuyển khoảng thời gian
if (bieuDoCotTop5PhimTheoLuoXem) {
    const thoigian = document.getElementsByClassName('thoi-gian-top-phim');
    for (let i = 0; i < thoigian.length; i++) {
        thoigian[i].addEventListener('click', function (e) {
            e.preventDefault();
            // console.log(thoigian[i]);
            const time = thoigian[i].dataset.value;
            const btnChangeTime = document.getElementById('btn-change-top-5');
            btnChangeTime.innerHTML = `<i class="fa-regular fa-calendar-days me-1 text-muted"></i> ${thoigian[i].innerText}`; // đổi tên ô chọn (ví dụ tháng này -> năm nay khi đổi lựa chọn)
            fetch(WEB_ROOT + "/admin/dashboard/layTop5PhimTheoLuotXem/" + time)
                .then(response => response.json())
                .then(data => {
                    // console.log(data);
                    if (bieuDoCotTop5) {
                        bieuDoCotTop5.data.labels = data.labels_ten_phim;
                        bieuDoCotTop5.data.datasets[0].data = data.data_luot_xem;
                        // Gọi lệnh update để kích hoạt hiệu ứng chuyển cảnh mượt mà
                        bieuDoCotTop5.update();
                    }
                })
        })
    }
    function taoBieuDoTopPhimTheoLuotXem() {
        let blueGradient = bieuDoCotTop5PhimTheoLuoXem.createLinearGradient(0, 0, 0, 400);
        blueGradient.addColorStop(0, '#00d2ff');   // Màu xanh da trời nhạt
        blueGradient.addColorStop(1, '#3a7bd5');   // Màu xanh dương đậm

        // Tạo gradient cho hover (ví dụ sáng hơn hoặc đậm hơn)
        let hoverGradient = bieuDoCotTop5PhimTheoLuoXem.createLinearGradient(0, 0, 0, 400);
        hoverGradient.addColorStop(0, '#00c6ff');
        hoverGradient.addColorStop(1, '#0072ff');
        fetch(WEB_ROOT + "/admin/dashboard/layTop5PhimTheoLuotXem/month")
            .then(response => response.json())
            .then(data => {
                console.log(data);
                bieuDoCotTop5 = new Chart(bieuDoCotTop5PhimTheoLuoXem, {
                    type: 'bar',
                    data: {
                        labels: data.labels_ten_phim,
                        datasets: [{
                            label: 'Số lượt xem',
                            data: data.data_luot_xem,

                            // --- Phối màu Gradient/Hiện đại ---
                            backgroundColor: blueGradient, // 
                            hoverBackgroundColor: hoverGradient,

                            // --- Tinh chỉnh hình dáng cột ---
                            borderRadius: 6,           // Bo góc tròn ở đầu thanh biểu đồ
                            borderSkipped: false,
                            barThickness: 18,          // Độ dày vừa vặn của thanh, không bị béo thô
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                ticks: {
                                    color: '#6c757d',
                                    font: { family: "'Inter', 'Segoe UI', sans-serif", size: 11 },
                                    minRotation: 0,
                                    maxRotation: 0
                                },
                                grid: {
                                    color: '#f1f3f5', // Đường lưới dọc mờ nhẹ để căn điểm
                                    drawBorder: false
                                }
                            },
                            y: {
                                grid: {
                                    display: false    // Ẩn hoàn toàn các đường lưới ngang để biểu đồ thông thoáng
                                },
                                ticks: {
                                    color: '#343a40',
                                    font: {
                                        family: "'Inter', 'Segoe UI', sans-serif",
                                        size: 12,
                                        weight: '500'
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 10,
                                borderRadius: 8,
                                titleFont: { family: "'Inter', sans-serif", size: 13 },
                                bodyFont: { family: "'Inter', sans-serif", size: 12 },
                            }
                        }
                    }
                });
            })
    }
    taoBieuDoTopPhimTheoLuotXem();
}

// Tạo biểu đồ cho xu hướng lượt xem nhiều nhất theo tháng, năm, toàn thời gian
const bieuDoDuongXuHuongLuotXem = document.getElementById('bieu-do-duong-xu-huong-luot-xem').getContext('2d');
let bieuDoXuHuongLuotXem; //dùng để cập nhật biểu đồ mỗi lần chuyển khoảng thời gian
if (bieuDoDuongXuHuongLuotXem) {
    const thoigian = document.getElementsByClassName('thoi-gian-xu-huong');
    for (let i = 0; i < thoigian.length; i++) {
        thoigian[i].addEventListener('click', function (e) {
            e.preventDefault();
            const time = thoigian[i].dataset.value;
            console.log(time);
            const btnChangeTime = document.getElementById('btn-change-xu-huong');
            btnChangeTime.innerHTML = `<i class="fa-regular fa-calendar-days me-1 text-muted"></i> ${thoigian[i].innerText}`;
            fetch(WEB_ROOT + "/admin/dashboard/layXuHuongLuotXem/" + time)
                .then(response => response.json())
                .then(data => {
                    // console.log(data);
                    if (bieuDoXuHuongLuotXem) {

                        bieuDoXuHuongLuotXem.data.labels = data.labels_thoi_gian;

                        bieuDoXuHuongLuotXem.data.datasets[0].data = data.data_luot_xem;
                        // Gọi lệnh update để kích hoạt hiệu ứng chuyển cảnh mượt mà
                        bieuDoXuHuongLuotXem.update();
                    }
                })
        })
    }
}
function taoBieuDoDuongXuHuongLuotXem() {
    fetch(WEB_ROOT + "/admin/dashboard/layXuHuongLuotXem/month")
        .then(response => response.json())
        .then(data => {
            console.log(data);
            const gradient = bieuDoDuongXuHuongLuotXem.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(13, 110, 253, 0.25)');  // Đậm ở trên cùng
            gradient.addColorStop(1, 'rgba(13, 110, 253, 0.00)');  // Mờ dần về 0 khi xuống đáy
            bieuDoXuHuongLuotXem = new Chart(bieuDoDuongXuHuongLuotXem, {
                type: 'line',
                data: {
                    labels: data.labels_thoi_gian,
                    datasets: [{
                        label: 'Lượt xem',
                        data: data.data_luot_xem,

                        // --- Tối ưu hóa đường Line ---
                        borderColor: '#0d6efd',         // Màu xanh chủ đạo tôn dáng
                        borderWidth: 3,                 // Độ dày vừa phải để tạo nét cao cấp
                        fill: true,                     // Cho phép đổ màu vùng miền
                        backgroundColor: gradient,      // Áp dụng biến Gradient mượt mà vừa tạo ở trên
                        tension: 0.35,                  // Độ uốn lượn vừa vặn, không quá gãy, không quá cong

                        // --- Cấu hình các nút chấm điểm (Points) ---
                        pointBackgroundColor: '#ffffff', // Ruột chấm màu trắng tạo điểm nhấn tương phản
                        pointBorderColor: '#0d6efd',     // Viền chấm trùng màu đường kẻ
                        pointBorderWidth: 2.5,
                        pointRadius: 4,                  // Trạng thái bình thường nhỏ gọn
                        pointHoverRadius: 7,             // Phóng to lên khi di chuột vào (Hover)
                        pointHoverBackgroundColor: '#0d6efd',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    // --- Hiệu ứng tương tác mượt mà ---
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },

                    scales: {
                        y: {
                            ticks: {
                                color: '#6c757d',        // Màu chữ xám nhẹ hiện đại thay vì đen xì
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif", // Font chữ hiện đại
                                    size: 14
                                }
                            },
                            grid: {
                                color: '#f1f3f5',        // Đường lưới ngang mờ tối đa để tôn đường kẻ chính
                                drawBorder: false        // Bỏ đường biên dọc thô cứng ngoài cùng bên trái
                            },
                            title: {
                                display: true,
                                text: 'Lượt xem',
                                color: '#495057',
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif",
                                    size: 12,
                                    weight: '600'
                                }
                            }
                        },
                        x: {
                            ticks: {
                                color: '#353e45',
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif",
                                    size: 14,
                                }
                            },
                            grid: {
                                display: false          // Ẩn hoàn toàn các đường lưới dọc (Bí quyết giúp chart chuẩn UI/UX)
                            },
                            title: {
                                display: true,
                                text: 'Thời gian',
                                color: '#495057',
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif",
                                    size: 16,
                                    weight: '600'
                                }
                            }
                        }
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',               // Đẩy chú thích về góc phải màn hình nhìn sang xịn mịn hơn
                            labels: {
                                boxWidth: 12,           // Thu nhỏ icon chú thích thành ô vuông nhỏ xinh
                                boxHeight: 12,
                                useBorderRadius: true,
                                borderRadius: 3,
                                color: '#495057',
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif",
                                    size: 12,
                                    weight: '500'
                                }
                            }
                        },
                        tooltip: {
                            // --- Thay đổi giao diện hộp thông tin khi di chuột vào ---
                            backgroundColor: '#1e293b', // Màu nền tối (Dark mode) thời thượng cho tooltip
                            titleColor: '#ffffff',
                            bodyColor: '#cbd5e1',
                            padding: 12,
                            borderRadius: 8,            // Bo góc tròn cho hộp thông tin
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            font: {
                                family: "'Inter', 'Segoe UI', sans-serif"
                            },
                            boxPadding: 6
                        }
                    }
                }
            });
        })

}
taoBieuDoDuongXuHuongLuotXem();

const bieuDoCotTop5PhimTheoBaoLoi = document.getElementById('bieu-do-cot-top-5-phim-theo-bao-loi').getContext('2d');
if (bieuDoCotTop5PhimTheoBaoLoi) {
    const redGradient = bieuDoCotTop5PhimTheoBaoLoi.createLinearGradient(0, 0, 0, 400); // Điều chỉnh 400 tùy theo chiều cao chart
    redGradient.addColorStop(0, 'rgba(255, 0, 0, 1.0)');    // Đỏ đậm ở điểm đầu
    redGradient.addColorStop(1, 'rgba(255, 0, 0, 0.1)');    // Đỏ nhạt dần ở điểm cuối
    fetch(WEB_ROOT + "/admin/dashboard/layTop5PhimTheoBaoLoiChuaXuLy")
        .then(response => response.json())
        .then(data => {
            console.log(data);
            new Chart(bieuDoCotTop5PhimTheoBaoLoi, {
                type: 'bar',
                data: {
                    labels: data.labels_ten_phim,
                    datasets: [{
                        label: 'Số báo lỗi',
                        data: data.data_bao_loi,

                        // --- Phối màu Gradient/Hiện đại ---
                        backgroundColor: redGradient, // 
                        hoverBackgroundColor: redGradient,

                        // --- Tinh chỉnh hình dáng cột ---
                        borderRadius: 6,           // Bo góc tròn ở đầu thanh biểu đồ
                        borderSkipped: false,
                        barThickness: 18,          // Độ dày vừa vặn của thanh, không bị béo thô
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            ticks: {
                                stepSize: 1,
                                color: '#6c757d',
                                font: { family: "'Inter', 'Segoe UI', sans-serif", size: 11 },
                                minRotation: 0,
                                maxRotation: 0
                            },
                            grid: {
                                color: '#f1f3f5', // Đường lưới dọc mờ nhẹ để căn điểm
                                drawBorder: false
                            }
                        },
                        y: {
                            grid: {
                                display: false    // Ẩn hoàn toàn các đường lưới ngang để biểu đồ thông thoáng
                            },
                            ticks: {
                                color: '#343a40',
                                font: {
                                    family: "'Inter', 'Segoe UI', sans-serif",
                                    size: 12,
                                    weight: '500'
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 10,
                            borderRadius: 8,
                            titleFont: { family: "'Inter', sans-serif", size: 13 },
                            bodyFont: { family: "'Inter', sans-serif", size: 12 },
                        }
                    }
                }
            });
        })
}