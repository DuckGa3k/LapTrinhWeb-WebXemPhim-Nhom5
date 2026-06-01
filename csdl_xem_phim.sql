-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 08:20 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `csdl_xem_phim`
--

-- --------------------------------------------------------

--
-- Table structure for table `baoloi`
--

CREATE TABLE `baoloi` (
  `Mabaoloi` int(11) NOT NULL,
  `Noidung` text DEFAULT NULL,
  `Thoigian` datetime DEFAULT current_timestamp(),
  `Trangthai` tinyint(4) NOT NULL DEFAULT 0,
  `Manguoidung` int(11) DEFAULT NULL,
  `Matapphim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `baoloi`
--

INSERT INTO `baoloi` (`Mabaoloi`, `Noidung`, `Thoigian`, `Trangthai`, `Manguoidung`, `Matapphim`) VALUES
(1, 'Lỗi không phát được video.', '2026-05-03 13:18:18', 0, 1, 1),
(2, 'Phụ đề bị lệch.', '2026-05-03 13:18:18', 0, 2, 2),
(3, 'Âm thanh nhỏ.', '2026-05-03 13:18:18', 0, 3, 3),
(4, 'Không load được tập phim.', '2026-05-03 13:18:18', 0, 4, 4),
(5, 'Hình ảnh bị mờ.', '2026-05-03 13:18:18', 0, 5, 5),
(6, 'Video bị giật.', '2026-05-03 13:18:18', 0, 1, 6),
(7, 'Không tìm thấy tập phim.', '2026-05-03 13:18:18', 0, 2, 8),
(8, 'Phim bị dừng giữa chừng.', '2026-05-03 13:18:18', 0, 3, 9),
(9, 'Không hiển thị phụ đề.', '2026-05-03 13:18:18', 0, 4, 10),
(10, 'Âm thanh bị rè.', '2026-05-03 13:18:18', 0, 5, 11),
(11, 'Video bị giật.', '2026-05-03 13:18:18', 1, 1, 8),
(12, 'Phụ đề hiển thị sai.', '2026-05-03 13:18:18', 1, 2, 9),
(13, 'Âm thanh nhỏ.', '2026-05-03 13:18:18', 1, 3, 10),
(14, 'Tập phim không load.', '2026-05-03 13:18:18', 1, 4, 11),
(15, 'Hình ảnh mờ.', '2026-05-03 13:18:18', 1, 5, 12),
(16, 'Video bị đứng hình.', '2026-05-03 13:18:18', 1, 1, 13),
(17, 'Thiếu tập phim.', '2026-05-03 13:18:18', 1, 2, 14),
(18, 'Phim bị dừng giữa chừng.', '2026-05-03 13:18:18', 1, 3, 15),
(19, 'Phụ đề không đồng bộ.', '2026-05-03 13:18:18', 1, 4, 16),
(20, 'Âm thanh bị rè.', '2026-05-03 13:18:18', 1, 5, 17);

-- --------------------------------------------------------

--
-- Table structure for table `binhluan`
--

CREATE TABLE `binhluan` (
  `Mabinhluan` int(11) NOT NULL,
  `Noidung` text NOT NULL,
  `Ngaytao` datetime DEFAULT current_timestamp(),
  `Trangthai` tinyint(4) NOT NULL DEFAULT 1,
  `Mabinhluancha` int(11) DEFAULT NULL,
  `Manguoidung` int(11) DEFAULT NULL,
  `Maphim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `binhluan`
--

INSERT INTO `binhluan` (`Mabinhluan`, `Noidung`, `Ngaytao`, `Trangthai`, `Mabinhluancha`, `Manguoidung`, `Maphim`) VALUES
(1, 'Phim này rất hay!', '2026-05-03 10:55:31', 1, NULL, 1, 1),
(2, 'Tình tiết hấp dẫn.', '2026-05-03 10:55:31', 1, NULL, 2, 1),
(3, 'Mình cũng thấy vậy.', '2026-05-03 10:55:31', 1, 1, 4, 1),
(4, 'Đúng rồi, xem cuốn hút.', '2026-05-03 10:55:31', 1, 2, 3, 1),
(5, 'Tuyệt đối điện ảnh.', '2026-05-03 10:55:31', 1, 1, 1, 1),
(6, 'Phim hay chộ nào', '2026-05-03 11:02:22', 1, NULL, 1, 2),
(7, 'Phim đáng để xem.', '2026-05-03 11:02:22', 1, NULL, 4, 2),
(8, 'Mình thích OST của phim.', '2026-05-03 11:02:22', 1, 7, 3, 2),
(9, 'Peak vl mấy con gà biết gì.', '2026-05-03 11:02:22', 1, 6, 3, 2),
(10, 'Tuyệt đối điện ảnh.', '2026-05-03 11:02:22', 1, 7, 2, 2),
(11, 'Phim quá hay, thằng bạn bị thực vật của tôi đã đứng dậy để tắt phim đi', '2026-05-03 11:03:08', 1, NULL, 2, 4),
(12, 'Quá hay.', '2026-05-03 11:03:08', 1, NULL, 5, 4),
(13, 'Nhạc phim tốt', '2026-05-03 11:03:08', 1, 12, 4, 4),
(14, 'Thích chê peak trong lòng t ko???.', '2026-05-03 11:03:08', 1, 11, 3, 4),
(15, 'Thể mà chê được thì chịu r', '2026-05-03 11:03:08', 1, 11, 2, 4),
(16, 'Phim này rất hay!', '2026-05-03 11:03:42', 1, NULL, 3, 10),
(17, 'Tình tiết hấp dẫn.', '2026-05-03 11:03:42', 1, NULL, 3, 10),
(18, 'Mình cũng thấy vậy.', '2026-05-03 11:03:42', 1, 16, 2, 10),
(19, 'Đúng rồi, xem cuốn hút.', '2026-05-03 11:03:42', 1, 16, 5, 10),
(20, 'Tuyệt đối điện ảnh.', '2026-05-03 11:03:42', 1, 16, 2, 10);

-- --------------------------------------------------------

--
-- Table structure for table `chitiettheloai`
--

CREATE TABLE `chitiettheloai` (
  `Matheloai` int(11) NOT NULL,
  `Maphim` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chitiettheloai`
--

INSERT INTO `chitiettheloai` (`Matheloai`, `Maphim`) VALUES
(11, 4),
(11, 6),
(11, 7),
(11, 8),
(11, 11),
(11, 12),
(11, 14),
(11, 15),
(12, 3),
(12, 6),
(12, 7),
(12, 8),
(12, 10),
(12, 11),
(12, 13),
(12, 14),
(12, 16),
(13, 3),
(13, 8),
(13, 10),
(13, 11),
(13, 14),
(13, 16),
(14, 3),
(14, 5),
(14, 8),
(14, 9),
(14, 10),
(14, 12),
(15, 1),
(15, 5),
(15, 13),
(16, 1),
(16, 2),
(16, 5),
(16, 14),
(17, 4),
(17, 7),
(17, 9),
(17, 12),
(17, 13),
(18, 4),
(19, 2),
(19, 9),
(19, 12),
(20, 2),
(21, 1),
(22, 1),
(22, 2),
(22, 3),
(22, 4),
(22, 5),
(22, 6),
(22, 7),
(23, 12),
(23, 13);

-- --------------------------------------------------------

--
-- Table structure for table `chitietwatchlist`
--

CREATE TABLE `chitietwatchlist` (
  `Manguoidung` int(11) NOT NULL,
  `Maphim` int(11) NOT NULL,
  `Thoigianluu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chitietwatchlist`
--

INSERT INTO `chitietwatchlist` (`Manguoidung`, `Maphim`, `Thoigianluu`) VALUES
(1, 1, '2026-05-03 11:17:18'),
(1, 2, '2026-05-03 11:17:18'),
(1, 3, '2026-05-03 11:17:18'),
(1, 4, '2026-05-03 11:17:18'),
(1, 5, '2026-05-03 11:17:18'),
(1, 6, '2026-05-03 11:17:18'),
(2, 4, '2026-05-03 11:17:18'),
(2, 5, '2026-05-03 11:17:18'),
(2, 6, '2026-05-03 11:17:18'),
(2, 7, '2026-05-03 11:17:18'),
(2, 8, '2026-05-03 11:17:18'),
(2, 9, '2026-05-03 11:17:18'),
(3, 7, '2026-05-03 11:17:18'),
(3, 8, '2026-05-03 11:17:18'),
(3, 9, '2026-05-03 11:17:18'),
(3, 10, '2026-05-03 11:17:18'),
(3, 11, '2026-05-03 11:17:18'),
(3, 12, '2026-05-03 11:17:18'),
(4, 10, '2026-05-03 11:17:18'),
(4, 11, '2026-05-03 11:17:18'),
(4, 12, '2026-05-03 11:17:18'),
(4, 13, '2026-05-03 11:17:18'),
(4, 14, '2026-05-03 11:17:18'),
(4, 15, '2026-05-03 11:17:18'),
(5, 2, '2026-05-03 11:17:18'),
(5, 6, '2026-05-03 11:17:18'),
(5, 13, '2026-05-03 11:17:18'),
(5, 14, '2026-05-03 11:17:18'),
(5, 15, '2026-05-03 11:17:18'),
(5, 16, '2026-05-03 11:17:18');

-- --------------------------------------------------------

--
-- Table structure for table `danhgia`
--

CREATE TABLE `danhgia` (
  `Madanhgia` int(11) NOT NULL,
  `Noidung` text DEFAULT NULL,
  `Xephang` tinyint(4) NOT NULL CHECK (`Xephang` between 1 and 5),
  `Thoigian` datetime DEFAULT current_timestamp(),
  `Manguoidung` int(11) DEFAULT NULL,
  `Maphim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `danhgia`
--

INSERT INTO `danhgia` (`Madanhgia`, `Noidung`, `Xephang`, `Thoigian`, `Manguoidung`, `Maphim`) VALUES
(1, 'Phim rất tuyệt vời!', 1, '2026-05-03 11:13:57', 1, 1),
(2, 'Phim hay, đáng xem.', 2, '2026-05-03 11:13:57', 1, 2),
(3, 'Nội dung khá ổn.', 3, '2026-05-03 11:13:57', 1, 3),
(4, 'Phim hơi chán.', 4, '2026-05-03 11:13:57', 1, 4),
(5, 'Phim tuyệt vời, mình thích.', 1, '2026-05-03 11:13:57', 2, 5),
(6, 'Phim hay, âm nhạc tốt.', 2, '2026-05-03 11:13:57', 2, 6),
(7, 'Khá ổn, xem được.', 3, '2026-05-03 11:13:57', 2, 7),
(8, 'Không hấp dẫn lắm.', 4, '2026-05-03 11:13:57', 2, 8),
(9, 'Phim tuyệt vời!', 1, '2026-05-03 11:13:57', 3, 9),
(10, 'Phim hay, tình tiết hấp dẫn.', 2, '2026-05-03 11:13:57', 3, 10),
(11, 'Khá ổn, nhân vật thú vị.', 3, '2026-05-03 11:13:57', 3, 11),
(12, 'Phim chán, không cuốn hút.', 4, '2026-05-03 11:13:57', 3, 12),
(13, 'Phim tuyệt vời, đáng xem.', 1, '2026-05-03 11:13:57', 4, 13),
(14, 'Phim hay, cảnh quay đẹp.', 2, '2026-05-03 11:13:57', 4, 14),
(15, 'Khá ổn, nội dung ổn.', 3, '2026-05-03 11:13:57', 4, 15),
(16, 'Phim dở tệ.', 5, '2026-05-03 11:13:57', 4, 16),
(17, 'Phim tuyệt vời!', 1, '2026-05-03 11:13:57', 5, 1),
(18, 'Phim hay, diễn xuất tốt.', 2, '2026-05-03 11:13:57', 5, 5),
(19, 'Khá ổn, xem giải trí.', 3, '2026-05-03 11:13:57', 5, 9),
(20, 'Phim chán, không hấp dẫn.', 4, '2026-05-03 11:13:57', 5, 13),
(21, 'Âm nhạc trong phim rất hay.', 2, '2026-05-03 11:13:57', 1, 5),
(22, 'Cảnh quay đẹp mắt.', 3, '2026-05-03 11:13:57', 1, 6),
(23, 'Phim khá ổn, xem giải trí.', 3, '2026-05-03 11:13:57', 1, 7),
(24, 'Phim dở tệ, không hấp dẫn.', 5, '2026-05-03 11:13:57', 1, 8),
(25, 'Phim tuyệt vời, tình tiết hấp dẫn.', 1, '2026-05-03 11:13:57', 2, 9),
(26, 'Phim hay, diễn xuất tốt.', 2, '2026-05-03 11:13:57', 2, 10),
(27, 'Khá ổn, nội dung ổn.', 3, '2026-05-03 11:13:57', 2, 11),
(28, 'Phim chán, không cuốn hút.', 4, '2026-05-03 11:13:57', 2, 12),
(29, 'Phim tuyệt vời, đáng xem.', 1, '2026-05-03 11:13:57', 3, 13),
(30, 'Phim hay, cảnh quay đẹp.', 2, '2026-05-03 11:13:57', 3, 14),
(31, 'Khá ổn, xem được.', 3, '2026-05-03 11:13:57', 3, 15),
(32, 'Phim dở tệ.', 5, '2026-05-03 11:13:57', 3, 16),
(33, 'Phim rất tuyệt vời!', 1, '2026-05-03 11:13:57', 4, 1),
(34, 'Phim hay, đáng xem.', 2, '2026-05-03 11:13:57', 4, 2),
(35, 'Nội dung khá ổn.', 3, '2026-05-03 11:13:57', 4, 3),
(36, 'Phim hơi chán.', 4, '2026-05-03 11:13:57', 4, 4),
(37, 'Phim hay, tình tiết hấp dẫn.', 2, '2026-05-03 11:13:57', 5, 2),
(38, 'Âm nhạc trong phim rất hay.', 2, '2026-05-03 11:13:57', 5, 6),
(39, 'Khá ổn, nhân vật thú vị.', 3, '2026-05-03 11:13:57', 5, 10),
(40, 'Phim chán, không cuốn hút.', 4, '2026-05-03 11:13:57', 5, 14);

-- --------------------------------------------------------

--
-- Table structure for table `lichsuxem`
--

CREATE TABLE `lichsuxem` (
  `Malichsuxem` int(11) NOT NULL,
  `Khoangthoigian` int(11) NOT NULL CHECK (`Khoangthoigian` >= 0),
  `Capnhatgannhat` datetime DEFAULT current_timestamp(),
  `Manguoidung` int(11) DEFAULT NULL,
  `Matapphim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `Manguoidung` int(11) NOT NULL,
  `Tenhienthi` varchar(150) NOT NULL,
  `Gioitinh` enum('Nam','Nữ','Khác') NOT NULL,
  `Email` varchar(150) NOT NULL,
  `SDT` varchar(50) NOT NULL,
  `Vaitro` enum('Thành viên','Admin') NOT NULL,
  `Matkhau` varchar(255) NOT NULL,
  `Avatar` varchar(255) DEFAULT NULL,
  `Trangthai` tinyint(4) NOT NULL DEFAULT 0,
  `Ngaytao` date DEFAULT current_timestamp(),
  `Ngaysinh` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`Manguoidung`, `Tenhienthi`, `Gioitinh`, `Email`, `SDT`, `Vaitro`, `Matkhau`, `Avatar`, `Trangthai`, `Ngaytao`, `Ngaysinh`) VALUES
(1, 'Nguyen Van A', 'Nam', 'nguyenvana_1995@example.com', '0912345678', 'Thành viên', '123456', NULL, 0, '2026-04-26', '1995-01-12'),
(2, 'Tran Thi B', 'Nữ', 'tranthib_19985@example.com', '0987654321', 'Thành viên', '123456', NULL, 0, '2026-04-26', '1998-03-25'),
(3, 'Le Van C', 'Nam', 'levanc_2000@example.com', '0909090909', 'Thành viên', '123456', NULL, 0, '2026-04-26', '2000-07-10'),
(4, 'Pham Thi D', 'Nữ', 'phamthid_19975@example.com', '0933334444', 'Thành viên', '123456', NULL, 0, '2026-04-26', '1997-11-05'),
(5, 'Hoang Van E', 'Nam', 'hoangvane_1999@example.com', '0944445555', 'Thành viên', '123456', NULL, 0, '2026-04-26', '1999-09-30'),
(6, 'Admin', 'Khác', 'admin@example.com', '0999999999', 'Admin', '123456', NULL, 0, '2026-04-26', '1990-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `phim`
--

CREATE TABLE `phim` (
  `Maphim` int(11) NOT NULL,
  `Tenphim` text NOT NULL,
  `Tenkhac` text DEFAULT NULL,
  `Gioithieu` text DEFAULT NULL,
  `Namsanxuat` year(4) DEFAULT NULL,
  `Thoiluong` int(11) DEFAULT NULL,
  `Dangphim` tinyint(4) NOT NULL DEFAULT 0,
  `Sotapdukien` int(11) DEFAULT 1,
  `Trangthai` tinyint(4) NOT NULL DEFAULT 0,
  `Chedohienthi` tinyint(4) DEFAULT 1,
  `thumbnail_public_id` varchar(255) NOT NULL,
  `poster_public_id` varchar(255) NOT NULL,
  `trailer_public_id` varchar(255) DEFAULT NULL,
  `Soluotxem` bigint(20) DEFAULT 0,
  `Maquocgia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phim`
--

INSERT INTO `phim` (`Maphim`, `Tenphim`, `Tenkhac`, `Gioithieu`, `Namsanxuat`, `Thoiluong`, `Dangphim`, `Sotapdukien`, `Trangthai`, `Chedohienthi`, `thumbnail_public_id`, `poster_public_id`, `trailer_public_id`, `Soluotxem`, `Maquocgia`) VALUES
(1, '5 Centimeters per Second', 'Byousoku 5 Centimeter / 5cm/s', 'Bộ phim kể về mối quan hệ giữa Takaki và Akari qua nhiều giai đoạn cuộc đời, từ thời thơ ấu đến trưởng thành. Khoảng cách địa lý và thời gian dần khiến hai người xa cách, phản ánh một câu chuyện tình buồn và rất thực tế về sự chia ly.', '2007', 63, 0, 1, 1, 1, 'thumbnail_mx6ftn', 'poster_aanfb7', 'trailer_qrfjmf', 4364, 3),
(2, 'Classroom of the Elite Season 4', 'Youkoso Jitsuryoku Shijou Shugi no Kyoushitsu e SS4 ', 'Tiếp nối câu chuyện tại trường cao trung Koudo Ikusei, nơi học sinh bị phân cấp khắc nghiệt dựa trên năng lực và điểm số. Nhân vật chính Ayanokouji tiếp tục che giấu thực lực và tham gia vào các cuộc đấu trí phức tạp giữa các lớp. Season 4 (nếu được sản xuất) dự kiến sẽ tiếp tục nội dung của light novel từ Year 2.', '2026', 24, 1, 12, 0, 1, 'thumbnail_l5eh9r', 'poster_r1th19', 'trailer_fkyxko', 85694, 3),
(3, 'Spirited Away', 'Sen to Chihiro no Kamikakushi/Vùng Đất Linh Hồn', 'Bộ phim kể về cô bé Chihiro vô tình lạc vào thế giới linh hồn sau khi cha mẹ bị biến thành heo. Để cứu họ và tìm đường trở về, cô phải làm việc trong một nhà tắm dành cho các vị thần, từ đó trải qua hành trình trưởng thành đầy kỳ ảo.', '2001', 125, 0, 1, 1, 1, 'thumbnail_ubihyv', 'poster_geesgv', 'trailer_jcqdbt', 4756, 3),
(4, 'Spy x Family', 'SPY×FAMILY', 'Câu chuyện xoay quanh điệp viên Twilight (Loid Forger) phải lập một “gia đình giả” để thực hiện nhiệm vụ. Tuy nhiên, anh không biết rằng vợ mình là sát thủ còn con gái lại có khả năng đọc suy nghĩ. Từ đó tạo nên nhiều tình huống hài hước xen lẫn hành động và cảm xúc gia đình.', '2022', 24, 1, 25, 0, 1, 'thumbnail_hw300f', 'poster_jnaqpl', 'trailerS1_ojdvys', 50482, 3),
(5, 'Your Name', 'Kimi no Na wa / Tên Cậu Là Gì?', 'Bộ phim kể về hai người xa lạ là Mitsuha và Taki bỗng nhiên bị hoán đổi cơ thể một cách bí ẩn. Khi họ dần làm quen với cuộc sống của nhau, một sự thật lớn hơn được hé lộ liên quan đến thời gian và định mệnh, khiến cả hai phải tìm cách gặp nhau trước khi mọi thứ biến mất.', '2016', 106, 0, 1, 1, 1, 'thumbnail_uquedb', 'poster_vlhpcm', 'Your_Name_-_Trailer_English_Subtitled_-_All_the_Anime_360p_h264_itbd7g', 30877, 3),
(6, 'Wistoria: Trượng và Kiếm', NULL, 'Will là một cậu bé bước vào học viện ma pháp với mục tiêu trở thành một ma pháp sư. Tuy là một người chăm chỉ thế nhưng cậu có một điểm yếu chết người đó là không thể sử dụng ma pháp. Nhận lại những cái nhìn lạnh lùng của các giáo viên và những bạn bè trong trường nhưng Will không bỏ cuộc mà vẫn hướng về phía trước. Ngay cả khi không thể sử dụng trượng, cậu vẫn cầm thanh kiếm trên tay chiến đấu theo cách riêng của mình trong một thế giới nơi ma pháp là tối cao. Tin vào sức mạnh của bản thân và để giữ lời hứa với người mình yêu quý.', '2024', 24, 1, 12, 0, 1, 'thumbnail_xko7c7', 'poster_psk7a8', 'trailer_cfnk4a', 8053, 3),
(7, 'Kill Blue', NULL, 'Sau một tai nạn biến gã sát thủ huyền thoại 39 tuổi thành cậu nhóc 13 tuổi, anh đành trà trộn vào trường cấp hai, vừa chật vật với chuyện học hành vừa thực hiện nhiệm vụ.', '2026', 24, 1, 12, 0, 1, 'thumbnail_najkoz', 'poster_p72tvg', 'trailer_airi8x', 2305, 3),
(8, 'Gachiakuta', NULL, 'Bị buộc tội giết người và ném xuống Hố, đứa trẻ mồ côi nọ gia nhập nhóm chiến binh diệt quái vật có sức mạnh đặc biệt để khám phá sự thật và trả thù.', '2025', 24, 1, 24, 0, 1, 'thumbnail_rq35nt', 'poster_kqaihp', 'trailer_twjs92', 4063, 3),
(9, 'Welcome to Demon School! Iruma-kun', 'Vào ma giới rồi đấy! Iruma-kun', 'Iruma – một cậu bé loài người bị đưa vào trường học quỷ, phải sống sót và hòa nhập trong thế giới kỳ lạ này.', '2019', 24, 1, 23, 0, 1, 'Thumbnail_av6vgw', 'Poster_r6nivr', 'Trailer_dya1w3', 21936, 3),
(10, 'Mary and the Witch’s Flower', 'Mary và đóa hoa phù thủy', 'Mary phát hiện một loài hoa ma thuật giúp cô có sức mạnh phù thủy tạm thời và bước vào thế giới phép thuật kỳ bí.', '2017', 103, 0, 1, 1, 1, 'Thumbnail_kyxfds', 'Poster_kqzrw2', 'Trailer_evfi3x', 5023, 3),
(11, 'Magi_ The Labyrinth of Magic', 'Magi - Mê cung thần thoại', 'Cuộc phiêu lưu của Aladdin và Alibaba trong thế giới đầy phép thuật, dungeon và quyền lực cổ đại.', '2012', 24, 1, 25, 0, 1, 'Thumbnail_bqsx9n', 'Poster_itfwji', 'Trailer_dvbeal', 7348, 3),
(12, 'Little Witch Academia SS1', NULL, 'Câu chuyện về Akko – một cô bé không có năng khiếu phép thuật nhưng vẫn quyết tâm theo học tại học viện phù thủy Luna Nova. Hành trình của Akko là minh chứng cho sự cố gắng và niềm tin.', '2017', 24, 1, 25, 0, 1, 'Thumbnail_wl59zs', 'Poster_byyrix', 'Trailer_ti2dgq', 9596, 3),
(13, 'Cardcaptor Sakura', 'Sakura Thủ lĩnh thẻ bài', 'Sakura vô tình giải phóng các lá bài phép thuật và phải thu thập lại chúng để tránh nguy hiểm cho thế giới.', '1998', 24, 1, 70, 0, 1, 'Thumbnail_gkyo8a', 'Poster_owowq5', 'Trailer_y7y0nx', 29573, 3),
(14, 'Demon Slayer: Kimetsu no Yaiba Mugen Train Arc', 'Thanh Gươm Diệt Quỷ / Chuyến Tàu Vô Tận', 'Kể về Tanjiro cùng những người bạn đã tới vùng đất của nhiệm vụ tiếp theo:\" Chuyến tàu vô tận\". Trên đường điều tra sự mất tích của các Kiếm Sĩ thuộc Đội Diệt Quỷ, Tanjiro và các đồng đội cùng Viêm Trụ Rengoku rơi vào Huyết Quỷ Thuật ảo mộng của Quỷ Hạ Huyền Enmu ', '2020', 117, 0, 1, 1, 1, 'thumbnail_ttxcy7', 'poster_wblv9y', 'trailer_laewbc', 60482, 3),
(15, 'Kaiju No 8', 'Quái vật số 8', 'Trong một thế giới bị tàn phá bởi những sinh vật khổng lồ Kaiju, Kafka Hibino khao khát gia nhập Lực lượng Phòng vệ. Cậu hứa sẽ cùng người bạn thời thơ ấu của mình, Mina Ashiro, nhập ngũ. Nhưng chẳng bao lâu, cuộc sống đã đưa họ đi những con đường khác nhau. Trong khi làm nhiệm vụ dọn dẹp sau các trận chiến với Kaiju, Kafka gặp Reno Ichikawa. Quyết tâm gia nhập Lực lượng Phòng vệ của Reno đã khơi dậy lời hứa của Kafka về việc cùng Mina bảo vệ nhân loại.', '2024', 24, 1, 12, 0, 1, 'thumbnail_mflfap', 'poster_ymamzl', 'trailer_ssgfvm', 38291, 3),
(16, 'Doraemon Movie 32: Nobita to Kiseki no Shima ~Animal Adventure~', 'Doraemon: Nobita và Phép màu đảo diệu kỳ', 'Kể về chuyến phiêu lưu mới của Nobita cùng những người bạn và chú mèo máy Doraemon đến một hòn đảo bí ẩn giữa đại dương. Khi vô tình phát hiện ra tấm bản đồ cổ dẫn đến “Đảo Diệu Kỳ”, nhóm bạn quyết định lên đường khám phá. Tại đây, họ gặp những sinh vật kỳ lạ, những cỗ máy cổ xưa và một bí mật có thể thay đổi cả thế giới. Trong hành trình đầy thử thách, Nobita phải học cách vượt qua nỗi sợ hãi, tin tưởng vào bản thân và sức mạnh của tình bạn để cứu lấy hòn đảo khỏi nguy cơ bị hủy diệt.', '2012', 100, 0, 1, 1, 1, 'Thumbnail_ugbgko', 'poster_c6logc', 'trailer_wcbmca', 7381, 3);

-- --------------------------------------------------------

--
-- Table structure for table `quocgia`
--

CREATE TABLE `quocgia` (
  `Maquocgia` int(11) NOT NULL,
  `Tenquocgia` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quocgia`
--

INSERT INTO `quocgia` (`Maquocgia`, `Tenquocgia`) VALUES
(1, 'Việt Nam'),
(2, 'Hoa Kỳ'),
(3, 'Nhật Bản'),
(4, 'Pháp'),
(5, 'Úc');

-- --------------------------------------------------------

--
-- Table structure for table `tapphim`
--

CREATE TABLE `tapphim` (
  `Matapphim` int(11) NOT NULL,
  `Tentapphim` text DEFAULT NULL,
  `Sotapphim` int(11) NOT NULL,
  `video_public_id` varchar(255) NOT NULL,
  `Chedohienthi` tinyint(4) DEFAULT 1 CHECK (`Chedohienthi` in (0,1)),
  `Maphim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tapphim`
--

INSERT INTO `tapphim` (`Matapphim`, `Tentapphim`, `Sotapphim`, `video_public_id`, `Chedohienthi`, `Maphim`) VALUES
(1, 'Movie #1', 1, 'trailer_qrfjmf', 1, 1),
(2, NULL, 5, '5_vcgzlb', 1, 2),
(3, NULL, 6, '6_phhxrt', 1, 2),
(4, NULL, 7, '7_ojbrdn', 1, 2),
(5, NULL, 8, '8_cjzqbw', 1, 2),
(6, 'Movie#1', 1, 'trailer_jcqdbt', 1, 3),
(8, NULL, 1, '1_wy3mkz', 1, 4),
(9, NULL, 2, '2_lcanhf', 1, 4),
(10, 'Movie#1', 1, 'Your_Name_-_Trailer_English_Subtitled_-_All_the_Anime_360p_h264_itbd7g', 1, 5),
(11, NULL, 1, '1_yvxcmo', 1, 6),
(12, NULL, 1, 'trailer_airi8x', 1, 7),
(13, NULL, 1, '1_ywsjrm', 1, 8),
(14, NULL, 2, '2_v7obns', 1, 8),
(15, NULL, 1, 'Trailer_dya1w3', 1, 9),
(16, 'Movie#1', 1, 'Trailer_evfi3x', 1, 10),
(17, NULL, 1, 'Trailer_dvbeal', 1, 11),
(18, NULL, 1, 'Trailer_ti2dgq', 1, 12),
(19, NULL, 1, 'Trailer_y7y0nx', 1, 13),
(20, 'Movie#1', 1, '1_qguomm', 1, 14),
(21, NULL, 1, '1_yk9aks', 1, 15),
(22, NULL, 2, '2_dlqnnc', 1, 15),
(23, NULL, 3, '3_xxnram', 1, 15),
(24, NULL, 4, '4_q2vml5', 1, 15),
(25, 'Movie#1', 1, '1_px2cfb', 1, 16);

-- --------------------------------------------------------

--
-- Table structure for table `theloai`
--

CREATE TABLE `theloai` (
  `Matheloai` int(11) NOT NULL,
  `Tentheloai` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theloai`
--

INSERT INTO `theloai` (`Matheloai`, `Tentheloai`) VALUES
(11, 'Hành động'),
(12, 'Phiêu lưu'),
(13, 'Giả tưởng'),
(14, 'Siêu nhiên'),
(15, 'Lãng mạn'),
(16, 'Drama'),
(17, 'Hài hước'),
(18, 'Gia đình'),
(19, 'Học đường'),
(20, 'Tâm lý'),
(21, 'Slice of Life'),
(22, 'Anime'),
(23, 'Phép thuật');

-- --------------------------------------------------------

--
-- Table structure for table `tuongtacbinhluan`
--

CREATE TABLE `tuongtacbinhluan` (
  `Manguoidung` int(11) NOT NULL,
  `Mabinhluan` int(11) NOT NULL,
  `Loaituongtac` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tuongtacbinhluan`
--

INSERT INTO `tuongtacbinhluan` (`Manguoidung`, `Mabinhluan`, `Loaituongtac`) VALUES
(1, 1, 1),
(1, 3, 1),
(1, 6, 0),
(1, 8, 1),
(1, 11, 1),
(1, 13, 0),
(1, 16, 1),
(1, 18, 1),
(2, 1, 0),
(2, 4, 1),
(2, 6, 1),
(2, 9, 0),
(2, 11, 1),
(2, 14, 1),
(2, 16, 0),
(2, 19, 1),
(3, 2, 1),
(3, 4, 0),
(3, 7, 1),
(3, 9, 1),
(3, 12, 0),
(3, 14, 1),
(3, 17, 1),
(3, 19, 0),
(4, 2, 1),
(4, 5, 1),
(4, 7, 0),
(4, 10, 1),
(4, 12, 1),
(4, 15, 0),
(4, 17, 1),
(4, 20, 1),
(5, 3, 0),
(5, 5, 1),
(5, 8, 1),
(5, 10, 0),
(5, 13, 1),
(5, 15, 1),
(5, 18, 0),
(5, 20, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baoloi`
--
ALTER TABLE `baoloi`
  ADD PRIMARY KEY (`Mabaoloi`),
  ADD KEY `Manguoidung` (`Manguoidung`),
  ADD KEY `Matapphim` (`Matapphim`);

--
-- Indexes for table `binhluan`
--
ALTER TABLE `binhluan`
  ADD PRIMARY KEY (`Mabinhluan`),
  ADD KEY `Mabinhluancha` (`Mabinhluancha`),
  ADD KEY `Manguoidung` (`Manguoidung`),
  ADD KEY `Maphim` (`Maphim`);

--
-- Indexes for table `chitiettheloai`
--
ALTER TABLE `chitiettheloai`
  ADD PRIMARY KEY (`Matheloai`,`Maphim`),
  ADD KEY `Maphim` (`Maphim`);

--
-- Indexes for table `chitietwatchlist`
--
ALTER TABLE `chitietwatchlist`
  ADD PRIMARY KEY (`Manguoidung`,`Maphim`),
  ADD KEY `Maphim` (`Maphim`);

--
-- Indexes for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`Madanhgia`),
  ADD KEY `Manguoidung` (`Manguoidung`),
  ADD KEY `Maphim` (`Maphim`);

--
-- Indexes for table `lichsuxem`
--
ALTER TABLE `lichsuxem`
  ADD PRIMARY KEY (`Malichsuxem`),
  ADD KEY `Manguoidung` (`Manguoidung`),
  ADD KEY `Matapphim` (`Matapphim`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`Manguoidung`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `phim`
--
ALTER TABLE `phim`
  ADD PRIMARY KEY (`Maphim`),
  ADD KEY `Maquocgia` (`Maquocgia`);

--
-- Indexes for table `quocgia`
--
ALTER TABLE `quocgia`
  ADD PRIMARY KEY (`Maquocgia`);

--
-- Indexes for table `tapphim`
--
ALTER TABLE `tapphim`
  ADD PRIMARY KEY (`Matapphim`);

--
-- Indexes for table `theloai`
--
ALTER TABLE `theloai`
  ADD PRIMARY KEY (`Matheloai`);

--
-- Indexes for table `tuongtacbinhluan`
--
ALTER TABLE `tuongtacbinhluan`
  ADD PRIMARY KEY (`Manguoidung`,`Mabinhluan`),
  ADD KEY `Mabinhluan` (`Mabinhluan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `baoloi`
--
ALTER TABLE `baoloi`
  MODIFY `Mabaoloi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `binhluan`
--
ALTER TABLE `binhluan`
  MODIFY `Mabinhluan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `Madanhgia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `lichsuxem`
--
ALTER TABLE `lichsuxem`
  MODIFY `Malichsuxem` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `Manguoidung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `phim`
--
ALTER TABLE `phim`
  MODIFY `Maphim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `quocgia`
--
ALTER TABLE `quocgia`
  MODIFY `Maquocgia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tapphim`
--
ALTER TABLE `tapphim`
  MODIFY `Matapphim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `theloai`
--
ALTER TABLE `theloai`
  MODIFY `Matheloai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `baoloi`
--
ALTER TABLE `baoloi`
  ADD CONSTRAINT `baoloi_ibfk_1` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `baoloi_ibfk_2` FOREIGN KEY (`Matapphim`) REFERENCES `tapphim` (`Matapphim`);

--
-- Constraints for table `binhluan`
--
ALTER TABLE `binhluan`
  ADD CONSTRAINT `binhluan_ibfk_1` FOREIGN KEY (`Mabinhluancha`) REFERENCES `binhluan` (`Mabinhluan`),
  ADD CONSTRAINT `binhluan_ibfk_2` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `binhluan_ibfk_3` FOREIGN KEY (`Maphim`) REFERENCES `phim` (`Maphim`);

--
-- Constraints for table `chitiettheloai`
--
ALTER TABLE `chitiettheloai`
  ADD CONSTRAINT `chitiettheloai_ibfk_1` FOREIGN KEY (`Matheloai`) REFERENCES `theloai` (`Matheloai`),
  ADD CONSTRAINT `chitiettheloai_ibfk_2` FOREIGN KEY (`Maphim`) REFERENCES `phim` (`Maphim`);

--
-- Constraints for table `chitietwatchlist`
--
ALTER TABLE `chitietwatchlist`
  ADD CONSTRAINT `chitietwatchlist_ibfk_1` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `chitietwatchlist_ibfk_2` FOREIGN KEY (`Maphim`) REFERENCES `phim` (`Maphim`);

--
-- Constraints for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`Maphim`) REFERENCES `phim` (`Maphim`);

--
-- Constraints for table `lichsuxem`
--
ALTER TABLE `lichsuxem`
  ADD CONSTRAINT `lichsuxem_ibfk_1` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `lichsuxem_ibfk_2` FOREIGN KEY (`Matapphim`) REFERENCES `tapphim` (`Matapphim`);

--
-- Constraints for table `phim`
--
ALTER TABLE `phim`
  ADD CONSTRAINT `phim_ibfk_1` FOREIGN KEY (`Maquocgia`) REFERENCES `quocgia` (`Maquocgia`);

--
-- Constraints for table `tapphim`
--
ALTER TABLE `tapphim`
  ADD CONSTRAINT `tapphim_ibfk_1` FOREIGN KEY (`Maphim`) REFERENCES `phim` (`Maphim`);

--
-- Constraints for table `tuongtacbinhluan`
--
ALTER TABLE `tuongtacbinhluan`
  ADD CONSTRAINT `tuongtacbinhluan_ibfk_1` FOREIGN KEY (`Manguoidung`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `tuongtacbinhluan_ibfk_2` FOREIGN KEY (`Mabinhluan`) REFERENCES `binhluan` (`Mabinhluan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
