-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2026 at 03:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `do_an_nhan_su`
--

-- --------------------------------------------------------

--
-- Table structure for table `chuc_vu`
--

CREATE TABLE `chuc_vu` (
  `id` int(11) NOT NULL,
  `ma_chuc_vu` varchar(20) NOT NULL,
  `ten_chuc_vu` varchar(100) NOT NULL,
  `muc_luong` decimal(15,0) DEFAULT 0,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chuc_vu`
--

INSERT INTO `chuc_vu` (`id`, `ma_chuc_vu`, `ten_chuc_vu`, `muc_luong`, `ngay_tao`) VALUES
(1, 'CV001', 'Giám đốc', 30000000, '2026-05-14 15:20:41'),
(2, 'CV002', 'Phó Giám đốc', 25000000, '2026-05-14 15:20:41'),
(3, 'CV003', 'Trưởng phòng', 18000000, '2026-05-14 15:20:41'),
(4, 'CV004', 'Phó phòng', 15000000, '2026-05-14 15:20:41'),
(5, 'CV005', 'Nhân viên', 10000000, '2026-05-14 15:20:41'),
(6, 'CV006', 'Thực tập sinh', 7000000, '2026-05-14 15:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `nhan_vien`
--

CREATE TABLE `nhan_vien` (
  `id` int(11) NOT NULL,
  `ma_nv` varchar(20) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `gioi_tinh` varchar(10) DEFAULT 'Nam',
  `ngay_sinh` date DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `so_dien_thoai` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT 'avatar5.png',
  `phong_ban_id` int(11) DEFAULT NULL,
  `chuc_vu_id` int(11) DEFAULT NULL,
  `trang_thai` varchar(30) DEFAULT 'Đang làm việc',
  `ngay_vao_lam` date DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhan_vien`
--

INSERT INTO `nhan_vien` (`id`, `ma_nv`, `ho_ten`, `gioi_tinh`, `ngay_sinh`, `dia_chi`, `so_dien_thoai`, `email`, `anh_dai_dien`, `phong_ban_id`, `chuc_vu_id`, `trang_thai`, `ngay_vao_lam`, `ngay_tao`) VALUES
(1, 'NV001', 'Nguyễn Văn An', 'Nam', '1985-03-15', 'Hà Nội', '0901234567', 'admin@company.com', 'avatar5.png', 1, 1, 'Đang làm việc', '2020-01-01', '2026-05-14 15:20:41'),
(2, 'NV002', 'Trần Thị Bích', 'Nữ', '1990-07-20', 'TP. Hồ Chí Minh', '0912345678', 'bich.tran@company.com', 'avatar5.png', 2, 3, 'Đang làm việc', '2021-03-15', '2026-05-14 15:20:41'),
(3, 'NV003', 'Lê Hoàng Cường', 'Nam', '1992-11-05', 'Đà Nẵng', '0923456789', 'cuong.le@company.com', 'avatar5.png', 4, 5, 'Đang làm việc', '2022-06-01', '2026-05-14 15:20:41'),
(4, 'NV004', 'Phạm Minh Đức', 'Nam', '1988-01-25', 'Hải Phòng', '0934567890', 'duc.pham@company.com', 'avatar5.png', 3, 4, 'Đang làm việc', '2021-09-01', '2026-05-14 15:20:41'),
(5, 'NV005', 'Hoàng Thị Ema', 'Nữ', '1995-05-10', 'Cần Thơ', '0945678901', 'ema.hoang@company.com', 'avatar5.png', 5, 5, 'Đang làm việc', '2023-01-10', '2026-05-14 15:20:41'),
(6, 'NV006', 'Nguyễn Gia Bách', 'Nam', '2005-10-15', '120 Yên Lãng', '0901234567', 'dlbach2005@gmail.com', 'avatar5.png', 1, 1, 'Đang làm việc', '2026-05-05', '2026-05-15 08:12:17'),
(7, 'NV007', 'Doãn Phan Anh', 'Nam', '2005-10-15', '120 Yên Lãng', '0901234567', 'dlbach2005@gmail.com', 'avatar5.png', 4, 6, 'Đã nghỉ việc', '2026-05-05', '2026-05-21 20:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `phong_ban`
--

CREATE TABLE `phong_ban` (
  `id` int(11) NOT NULL,
  `ma_phong` varchar(20) NOT NULL,
  `ten_phong` varchar(100) NOT NULL,
  `mo_ta` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phong_ban`
--

INSERT INTO `phong_ban` (`id`, `ma_phong`, `ten_phong`, `mo_ta`, `ngay_tao`) VALUES
(1, 'PB001', 'Phòng Giám đốc', 'Ban lãnh đạo công ty', '2026-05-14 15:20:41'),
(2, 'PB002', 'Phòng Nhân sự', 'Quản lý tuyển dụng, đào tạo, nhân sự', '2026-05-14 15:20:41'),
(3, 'PB003', 'Phòng Kế toán', 'Quản lý tài chính, kế toán', '2026-05-14 15:20:41'),
(4, 'PB004', 'Phòng Kỹ thuật', 'Phát triển sản phẩm, kỹ thuật', '2026-05-14 15:20:41'),
(5, 'PB005', 'Phòng Kinh doanh', 'Bán hàng, marketing, chăm sóc khách hàng', '2026-05-14 15:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `id` int(11) NOT NULL,
  `nhan_vien_id` int(11) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `quyen` varchar(20) DEFAULT 'nhan_vien',
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tai_khoan`
--

INSERT INTO `tai_khoan` (`id`, `nhan_vien_id`, `email`, `mat_khau`, `quyen`, `ngay_tao`) VALUES
(1, 1, 'admin@gmail.com', '$2y$10$Ypbhi3lA8U8.rgvGeStyqeZeRHlacwJ.NPZfdmG7Ni1.u5qm7esvS', 'nhan_vien', '2026-05-14 15:20:41'),
(2, 2, 'bich.tran@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nhan_vien', '2026-05-14 15:20:41'),
(3, 3, 'backdoor@gmail.com', '$2y$10$fnGMPwBZwUFqUwPXW7S4D.m4Ep1ZQfcfI47E3CjIBLdM/CW95xtwe', 'nhan_vien', '2026-05-14 15:24:16'),
(4, 6, 'dlbach2005@gmail.com', '$2y$10$sP2FF/i22OUtsEfQSB.6ouHe1LqeXogqkjfuQ5Dz4IGgUTxmc6Epu', 'admin', '2026-05-15 08:12:40');

-- --------------------------------------------------------

--
-- Table structure for table `ung_luong`
--

CREATE TABLE `ung_luong` (
  `id` int(11) NOT NULL,
  `nhan_vien_id` int(11) NOT NULL,
  `so_tien_ung` decimal(15,0) NOT NULL DEFAULT 0,
  `ghi_chu` varchar(500) DEFAULT NULL,
  `trang_thai` varchar(30) DEFAULT 'Chờ duyệt',
  `nguoi_duyet_id` int(11) DEFAULT NULL,
  `ngay_ung` datetime DEFAULT current_timestamp(),
  `ngay_duyet` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ung_luong`
--

INSERT INTO `ung_luong` (`id`, `nhan_vien_id`, `so_tien_ung`, `ghi_chu`, `trang_thai`, `nguoi_duyet_id`, `ngay_ung`, `ngay_duyet`) VALUES
(1, 3, 5000000, 'Ứng tiền đóng học phí', 'Từ chối', 4, '2026-05-14 15:20:41', '2026-05-22 10:33:32'),
(2, 5, 3000000, 'Ứng tiền sửa xe', 'Từ chối', 4, '2026-05-14 15:20:41', '2026-05-22 13:48:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chuc_vu`
--
ALTER TABLE `chuc_vu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_ma_chuc_vu` (`ma_chuc_vu`);

--
-- Indexes for table `nhan_vien`
--
ALTER TABLE `nhan_vien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_ma_nv` (`ma_nv`),
  ADD KEY `fk_nv_phongban` (`phong_ban_id`),
  ADD KEY `fk_nv_chucvu` (`chuc_vu_id`);

--
-- Indexes for table `phong_ban`
--
ALTER TABLE `phong_ban`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_ma_phong` (`ma_phong`);

--
-- Indexes for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tk_email` (`email`),
  ADD UNIQUE KEY `uk_tk_nhanvien` (`nhan_vien_id`);

--
-- Indexes for table `ung_luong`
--
ALTER TABLE `ung_luong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ul_nhanvien` (`nhan_vien_id`),
  ADD KEY `fk_ul_nguoiduyet` (`nguoi_duyet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chuc_vu`
--
ALTER TABLE `chuc_vu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `nhan_vien`
--
ALTER TABLE `nhan_vien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `phong_ban`
--
ALTER TABLE `phong_ban`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ung_luong`
--
ALTER TABLE `ung_luong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `nhan_vien`
--
ALTER TABLE `nhan_vien`
  ADD CONSTRAINT `fk_nv_chucvu` FOREIGN KEY (`chuc_vu_id`) REFERENCES `chuc_vu` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nv_phongban` FOREIGN KEY (`phong_ban_id`) REFERENCES `phong_ban` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD CONSTRAINT `fk_tk_nhanvien` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `ung_luong`
--
ALTER TABLE `ung_luong`
  ADD CONSTRAINT `fk_ul_nguoiduyet` FOREIGN KEY (`nguoi_duyet_id`) REFERENCES `tai_khoan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ul_nhanvien` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
