-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 31, 2026 lúc 04:50 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quan_ly_dieu_phoi_cap_cuu`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chuyen_cap_cuu`
--

CREATE TABLE `chuyen_cap_cuu` (
  `ma_chuyen` int(11) NOT NULL,
  `ma_yeu_cau` int(11) NOT NULL,
  `thoi_gian_bat_dau` datetime DEFAULT NULL,
  `thoi_gian_hoan_thanh` datetime DEFAULT NULL,
  `trang_thai_chuyen` enum('CHO_PHAN_CONG','DA_PHAN_CONG','DANG_DI_CHUYEN','DA_DEN_NOI','DANG_VAN_CHUYEN','HOAN_THANH','DA_HUY') NOT NULL DEFAULT 'CHO_PHAN_CONG',
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chuyen_cap_cuu`
--

INSERT INTO `chuyen_cap_cuu` (`ma_chuyen`, `ma_yeu_cau`, `thoi_gian_bat_dau`, `thoi_gian_hoan_thanh`, `trang_thai_chuyen`, `ghi_chu`) VALUES
(1, 1, '2026-10-19 08:05:00', '2026-10-19 08:45:00', 'HOAN_THANH', 'Hoàn thành chuyến cấp cứu'),
(2, 2, '2026-10-20 09:20:00', '2026-10-20 10:00:00', 'HOAN_THANH', NULL),
(3, 3, '2026-10-21 14:25:00', '2026-10-21 15:10:00', 'HOAN_THANH', NULL),
(4, 4, '2026-10-23 07:35:00', '2026-10-23 08:15:00', 'HOAN_THANH', NULL),
(5, 5, '2026-10-25 15:15:00', '2026-10-25 16:10:00', 'HOAN_THANH', NULL),
(6, 6, '2026-10-26 10:05:00', '2026-10-26 10:50:00', 'HOAN_THANH', NULL),
(7, 7, '2026-10-28 16:35:00', '2026-10-28 17:20:00', 'HOAN_THANH', NULL),
(8, 8, '2026-10-30 08:50:00', '2026-10-30 09:30:00', 'HOAN_THANH', NULL),
(9, 9, '2026-11-01 09:05:00', '2026-11-01 09:45:00', 'HOAN_THANH', NULL),
(10, 10, '2026-11-02 14:05:00', '2026-11-02 14:50:00', 'HOAN_THANH', NULL),
(11, 11, '2026-11-03 08:25:00', '2026-11-03 09:10:00', 'HOAN_THANH', NULL),
(12, 12, '2026-11-04 15:50:00', '2026-11-04 16:40:00', 'HOAN_THANH', NULL),
(13, 13, '2026-11-05 10:20:00', '2026-11-05 11:00:00', 'HOAN_THANH', NULL),
(14, 14, '2026-11-06 16:05:00', '2026-11-06 16:50:00', 'HOAN_THANH', NULL),
(15, 15, '2026-11-08 07:45:00', '2026-11-08 08:30:00', 'HOAN_THANH', NULL),
(16, 16, '2026-11-10 14:35:00', '2026-11-10 15:20:00', 'HOAN_THANH', NULL),
(17, 17, '2026-11-12 08:15:00', '2026-11-12 09:00:00', 'HOAN_THANH', NULL),
(18, 18, '2026-11-14 15:25:00', '2026-11-14 16:15:00', 'HOAN_THANH', NULL),
(19, 19, '2026-11-16 09:35:00', '2026-11-16 10:20:00', 'HOAN_THANH', NULL),
(20, 20, '2026-11-18 16:15:00', '2026-11-18 17:00:00', 'HOAN_THANH', NULL),
(21, 21, NULL, NULL, 'DA_HUY', 'Người liên hệ yêu cầu hủy chuyến'),
(22, 22, NULL, NULL, 'DA_HUY', 'Người bệnh đã sử dụng phương tiện khác'),
(23, 23, NULL, NULL, 'DA_HUY', 'Người liên hệ không còn nhu cầu hỗ trợ'),
(24, 24, NULL, NULL, 'DA_HUY', 'Đã phân công, đang chờ xuất phát'),
(25, 25, '2026-11-25 22:35:00', '2026-12-17 00:11:47', 'HOAN_THANH', 'Đang vận chuyển người bệnh'),
(26, 28, '2026-12-04 23:14:29', '2026-12-05 15:41:15', 'HOAN_THANH', NULL),
(27, 29, '2026-12-17 00:06:24', '2026-12-17 00:12:50', 'HOAN_THANH', NULL),
(28, 33, '2026-12-17 08:57:30', '2026-12-17 16:09:32', 'HOAN_THANH', NULL),
(29, 34, '2026-12-21 16:09:09', '2026-12-21 16:10:24', 'HOAN_THANH', NULL),
(30, 35, '2026-12-21 16:09:12', '2026-12-21 16:10:08', 'HOAN_THANH', NULL),
(31, 36, '2026-12-22 21:30:11', NULL, 'DANG_DI_CHUYEN', NULL),
(32, 37, '2026-12-29 09:27:36', NULL, 'DANG_VAN_CHUYEN', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_dieu_phoi`
--

CREATE TABLE `lich_su_dieu_phoi` (
  `ma_lich_su_dp` int(11) NOT NULL,
  `ma_chuyen` int(11) NOT NULL,
  `ma_phan_cong` int(11) NOT NULL,
  `ma_nv_dieu_phoi` int(11) NOT NULL,
  `thoi_gian_dieu_phoi` datetime NOT NULL DEFAULT current_timestamp(),
  `noi_dung_dieu_phoi` text NOT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_dieu_phoi`
--

INSERT INTO `lich_su_dieu_phoi` (`ma_lich_su_dp`, `ma_chuyen`, `ma_phan_cong`, `ma_nv_dieu_phoi`, `thoi_gian_dieu_phoi`, `noi_dung_dieu_phoi`, `ghi_chu`) VALUES
(1, 1, 1, 1, '2026-10-19 08:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 1'),
(2, 2, 2, 1, '2026-10-20 09:18:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 2'),
(3, 3, 3, 2, '2026-10-21 14:23:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 3'),
(4, 4, 4, 1, '2026-10-23 07:33:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 4, Mã tài xế: 4, Mã nhân viên y tế: 4'),
(5, 5, 26, 2, '2026-10-25 15:11:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 1'),
(6, 5, 5, 2, '2026-10-25 15:13:00', 'Thay đổi phân công chuyến cấp cứu', 'Mã xe: 5, Mã tài xế: 5, Mã nhân viên y tế: 5'),
(7, 6, 6, 1, '2026-10-26 10:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 6'),
(8, 7, 7, 2, '2026-10-28 16:33:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 7'),
(9, 8, 8, 1, '2026-10-30 08:48:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 8'),
(10, 9, 9, 1, '2026-11-01 09:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 4, Mã tài xế: 4, Mã nhân viên y tế: 9'),
(11, 10, 10, 2, '2026-11-02 14:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 5, Mã tài xế: 5, Mã nhân viên y tế: 10'),
(12, 11, 11, 1, '2026-11-03 08:23:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 1'),
(13, 12, 27, 2, '2026-11-04 15:46:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 3, Mã nhân viên y tế: 2'),
(14, 12, 12, 2, '2026-11-04 15:48:00', 'Thay đổi phân công chuyến cấp cứu', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 2'),
(15, 13, 13, 1, '2026-11-05 10:18:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 3'),
(16, 14, 14, 2, '2026-11-06 16:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 4, Mã tài xế: 4, Mã nhân viên y tế: 4'),
(17, 15, 15, 1, '2026-11-08 07:43:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 5, Mã tài xế: 5, Mã nhân viên y tế: 5'),
(18, 16, 16, 2, '2026-11-10 14:33:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 6'),
(19, 17, 17, 1, '2026-11-12 08:13:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 7'),
(20, 18, 28, 2, '2026-11-14 15:21:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 7'),
(21, 18, 18, 2, '2026-11-14 15:23:00', 'Thay đổi phân công chuyến cấp cứu', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 8'),
(22, 19, 19, 1, '2026-11-16 09:33:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 4, Mã tài xế: 4, Mã nhân viên y tế: 9'),
(23, 20, 20, 2, '2026-11-18 16:13:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 5, Mã tài xế: 5, Mã nhân viên y tế: 10'),
(24, 21, 21, 1, '2026-11-19 08:33:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 1'),
(25, 22, 22, 2, '2026-11-20 14:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 2'),
(26, 23, 23, 1, '2026-11-21 10:03:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 3, Mã tài xế: 3, Mã nhân viên y tế: 3'),
(27, 25, 25, 1, '2026-11-25 22:32:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 2, Mã tài xế: 2, Mã nhân viên y tế: 2'),
(28, 24, 24, 1, '2026-11-25 22:52:00', 'Phân công xe, tài xế và nhân viên y tế', 'Mã xe: 1, Mã tài xế: 1, Mã nhân viên y tế: 1'),
(32, 21, 21, 1, '2026-11-19 08:35:00', 'Hủy phân công', 'Người liên hệ yêu cầu hủy'),
(33, 22, 22, 2, '2026-11-20 14:05:00', 'Hủy phân công', 'Người bệnh sử dụng phương tiện khác'),
(34, 23, 23, 1, '2026-11-21 10:05:00', 'Hủy phân công', 'Không còn nhu cầu hỗ trợ'),
(35, 26, 29, 1, '2026-12-04 22:41:44', 'Phân công chuyến cấp cứu #26 cho yêu cầu #28.\nXe cấp cứu: 84A-100.04.\nTài xế: Lê Hoàng Nam.\nNhân viên y tế: Lê Thị Ngọc Anh.\nNgười phân công: Nguyễn Minh Hoàng.', 'Mẫu'),
(36, 25, 30, 1, '2026-12-05 15:21:48', 'Thay thế nguồn lực chuyến #25\nPhân công cũ: #25\nPhân công mới: #30\nNhân viên y tế: Trần Văn Minh → Phạm Hoàng Phúc\nLý do: cho phù hợp', 'cho phù hợp'),
(37, 24, 24, 1, '2026-12-05 15:40:04', 'Hủy chuyến cấp cứu #24\nLý do: Hủy chuyến', 'Hủy chuyến'),
(38, 26, 29, 1, '2026-12-05 15:41:15', 'Hoàn thành chuyến cấp cứu #26\nYêu cầu: #28\nXe: 84A-100.04 - Bảo trì\nTài xế: Lê Hoàng Nam - Tạm nghỉ\nNhân viên y tế: Lê Thị Ngọc Anh - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(39, 25, 31, 1, '2026-12-05 21:35:52', 'Thay thế nguồn lực chuyến #25\nPhân công cũ: #30\nPhân công mới: #31\nXe cấp cứu: 84A-100.02 → 84A-100.01\nLý do: thay đổi xe mới', 'thay đổi xe mới'),
(40, 27, 32, 1, '2026-12-17 00:05:52', 'Phân công chuyến cấp cứu #27 cho yêu cầu #29.\nXe cấp cứu: 84A-100.05.\nTài xế: Nguyễn Văn Hùng.\nNhân viên y tế: Nguyễn Thị Thanh Mai.\nNgười phân công: Nguyễn Minh Hoàng.', NULL),
(41, 25, 31, 1, '2026-12-17 00:11:47', 'Hoàn thành chuyến cấp cứu #25\nYêu cầu: #25\nXe: 84A-100.01 - Bảo trì\nTài xế: Trần Minh Đức - Tạm nghỉ\nNhân viên y tế: Phạm Hoàng Phúc - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(42, 27, 32, 1, '2026-12-17 00:12:50', 'Hoàn thành chuyến cấp cứu #27\nYêu cầu: #29\nXe: 84A-100.05 - Bảo trì\nTài xế: Nguyễn Văn Hùng - Tạm nghỉ\nNhân viên y tế: Nguyễn Thị Thanh Mai - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(43, 28, 33, 1, '2026-12-17 08:54:18', 'Phân công chuyến cấp cứu #28 cho yêu cầu #33.\nXe cấp cứu: 84A-100.03.\nTài xế: Lê Hoàng Nam.\nNhân viên y tế: Huỳnh Quốc Bảo.\nNgười phân công: Nguyễn Minh Hoàng.', NULL),
(44, 28, 33, 1, '2026-12-17 16:09:32', 'Hoàn thành chuyến cấp cứu #28\nYêu cầu: #33\nXe: 84A-100.03 - Bảo trì\nTài xế: Lê Hoàng Nam - Tạm nghỉ\nNhân viên y tế: Huỳnh Quốc Bảo - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(45, 29, 34, 1, '2026-12-17 16:11:07', 'Phân công chuyến cấp cứu #29 cho yêu cầu #34.\nXe cấp cứu: 84A-100.04.\nTài xế: Phạm Quốc Thành.\nNhân viên y tế: Đặng Thị Mỹ Linh.\nNgười phân công: Nguyễn Minh Hoàng.', NULL),
(46, 30, 35, 1, '2026-12-21 16:08:49', 'Phân công chuyến cấp cứu #30 cho yêu cầu #35.\nXe cấp cứu: 84A-100.05.\nTài xế: Võ Thanh Bình.\nNhân viên y tế: Phan Minh Tuấn.\nNgười phân công: Nguyễn Minh Hoàng.', NULL),
(47, 30, 35, 1, '2026-12-21 16:10:08', 'Hoàn thành chuyến cấp cứu #30\nYêu cầu: #35\nXe: 84A-100.05 - Bảo trì\nTài xế: Võ Thanh Bình - Tạm nghỉ\nNhân viên y tế: Phan Minh Tuấn - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(48, 29, 34, 1, '2026-12-21 16:10:24', 'Hoàn thành chuyến cấp cứu #29\nYêu cầu: #34\nXe: 84A-100.04 - Bảo trì\nTài xế: Phạm Quốc Thành - Tạm nghỉ\nNhân viên y tế: Đặng Thị Mỹ Linh - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng', NULL),
(49, 31, 36, 1, '2026-12-22 21:27:41', 'Phân công chuyến cấp cứu #31 cho yêu cầu #36.\nXe cấp cứu: 84A-100.01.\nTài xế: Nguyễn Văn Hùng.\nNhân viên y tế: Trần Văn Minh.\nNgười phân công: Nguyễn Minh Hoàng.', 'tranh thru lên'),
(50, 32, 37, 1, '2026-12-29 09:22:17', 'Phân công chuyến cấp cứu #32 cho yêu cầu #37.\nXe cấp cứu: 84A-100.02.\nTài xế: Trần Minh Đức.\nNhân viên y tế: Nguyễn Thị Thanh Mai.\nNgười phân công: Nguyễn Minh Hoàng.', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_trang_thai`
--

CREATE TABLE `lich_su_trang_thai` (
  `ma_lich_su_tt` int(11) NOT NULL,
  `ma_chuyen` int(11) NOT NULL,
  `ma_tai_khoan` int(11) NOT NULL,
  `trang_thai_cu` enum('CHO_PHAN_CONG','DA_PHAN_CONG','DANG_DI_CHUYEN','DA_DEN_NOI','DANG_VAN_CHUYEN','HOAN_THANH','DA_HUY') DEFAULT NULL,
  `trang_thai_moi` enum('CHO_PHAN_CONG','DA_PHAN_CONG','DANG_DI_CHUYEN','DA_DEN_NOI','DANG_VAN_CHUYEN','HOAN_THANH','DA_HUY') NOT NULL,
  `thoi_gian_cap_nhat` datetime NOT NULL DEFAULT current_timestamp(),
  `noi_dung_ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_trang_thai`
--

INSERT INTO `lich_su_trang_thai` (`ma_lich_su_tt`, `ma_chuyen`, `ma_tai_khoan`, `trang_thai_cu`, `trang_thai_moi`, `thoi_gian_cap_nhat`, `noi_dung_ghi_chu`) VALUES
(1, 1, 2, NULL, 'CHO_PHAN_CONG', '2026-10-19 08:00:00', 'Khởi tạo chuyến cấp cứu'),
(2, 1, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-19 08:03:00', 'Đã phân công xe và nhân sự'),
(3, 1, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-19 08:05:00', 'Xe cấp cứu đã xuất phát'),
(4, 1, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-19 08:15:00', 'Xe đã đến địa điểm đón'),
(5, 1, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-19 08:25:00', 'Đang vận chuyển người bệnh'),
(6, 1, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-19 08:45:00', 'Hoàn thành chuyến cấp cứu'),
(7, 2, 2, NULL, 'CHO_PHAN_CONG', '2026-10-20 09:15:00', 'Khởi tạo chuyến cấp cứu'),
(8, 2, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-20 09:18:00', 'Đã phân công xe và nhân sự'),
(9, 2, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-20 09:20:00', 'Xe cấp cứu đã xuất phát'),
(10, 2, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-20 09:30:00', 'Xe đã đến địa điểm đón'),
(11, 2, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-20 09:40:00', 'Đang vận chuyển người bệnh'),
(12, 2, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-20 10:00:00', 'Hoàn thành chuyến cấp cứu'),
(13, 3, 3, NULL, 'CHO_PHAN_CONG', '2026-10-21 14:20:00', 'Khởi tạo chuyến cấp cứu'),
(14, 3, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-21 14:23:00', 'Đã phân công xe và nhân sự'),
(15, 3, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-21 14:25:00', 'Xe cấp cứu đã xuất phát'),
(16, 3, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-21 14:35:00', 'Xe đã đến địa điểm đón'),
(17, 3, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-21 14:45:00', 'Đang vận chuyển người bệnh'),
(18, 3, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-21 15:10:00', 'Hoàn thành chuyến cấp cứu'),
(19, 4, 2, NULL, 'CHO_PHAN_CONG', '2026-10-23 07:30:00', 'Khởi tạo chuyến cấp cứu'),
(20, 4, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-23 07:33:00', 'Đã phân công xe và nhân sự'),
(21, 4, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-23 07:35:00', 'Xe cấp cứu đã xuất phát'),
(22, 4, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-23 07:45:00', 'Xe đã đến địa điểm đón'),
(23, 4, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-23 07:55:00', 'Đang vận chuyển người bệnh'),
(24, 4, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-23 08:15:00', 'Hoàn thành chuyến cấp cứu'),
(25, 5, 3, NULL, 'CHO_PHAN_CONG', '2026-10-25 15:10:00', 'Khởi tạo chuyến cấp cứu'),
(26, 5, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-25 15:11:00', 'Đã phân công xe và nhân sự'),
(27, 5, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-25 15:15:00', 'Xe cấp cứu đã xuất phát'),
(28, 5, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-25 15:25:00', 'Xe đã đến địa điểm đón'),
(29, 5, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-25 15:35:00', 'Đang vận chuyển người bệnh'),
(30, 5, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-25 16:10:00', 'Hoàn thành chuyến cấp cứu'),
(31, 6, 2, NULL, 'CHO_PHAN_CONG', '2026-10-26 10:00:00', 'Khởi tạo chuyến cấp cứu'),
(32, 6, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-26 10:03:00', 'Đã phân công xe và nhân sự'),
(33, 6, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-26 10:05:00', 'Xe cấp cứu đã xuất phát'),
(34, 6, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-26 10:15:00', 'Xe đã đến địa điểm đón'),
(35, 6, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-26 10:25:00', 'Đang vận chuyển người bệnh'),
(36, 6, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-26 10:50:00', 'Hoàn thành chuyến cấp cứu'),
(37, 7, 3, NULL, 'CHO_PHAN_CONG', '2026-10-28 16:30:00', 'Khởi tạo chuyến cấp cứu'),
(38, 7, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-28 16:33:00', 'Đã phân công xe và nhân sự'),
(39, 7, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-28 16:35:00', 'Xe cấp cứu đã xuất phát'),
(40, 7, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-28 16:45:00', 'Xe đã đến địa điểm đón'),
(41, 7, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-28 16:55:00', 'Đang vận chuyển người bệnh'),
(42, 7, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-28 17:20:00', 'Hoàn thành chuyến cấp cứu'),
(43, 8, 2, NULL, 'CHO_PHAN_CONG', '2026-10-30 08:45:00', 'Khởi tạo chuyến cấp cứu'),
(44, 8, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-10-30 08:48:00', 'Đã phân công xe và nhân sự'),
(45, 8, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-10-30 08:50:00', 'Xe cấp cứu đã xuất phát'),
(46, 8, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-10-30 09:00:00', 'Xe đã đến địa điểm đón'),
(47, 8, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-10-30 09:10:00', 'Đang vận chuyển người bệnh'),
(48, 8, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-10-30 09:30:00', 'Hoàn thành chuyến cấp cứu'),
(49, 9, 2, NULL, 'CHO_PHAN_CONG', '2026-11-01 09:00:00', 'Khởi tạo chuyến cấp cứu'),
(50, 9, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-01 09:03:00', 'Đã phân công xe và nhân sự'),
(51, 9, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-01 09:05:00', 'Xe cấp cứu đã xuất phát'),
(52, 9, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-01 09:15:00', 'Xe đã đến địa điểm đón'),
(53, 9, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-01 09:25:00', 'Đang vận chuyển người bệnh'),
(54, 9, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-01 09:45:00', 'Hoàn thành chuyến cấp cứu'),
(55, 10, 3, NULL, 'CHO_PHAN_CONG', '2026-11-02 14:00:00', 'Khởi tạo chuyến cấp cứu'),
(56, 10, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-02 14:03:00', 'Đã phân công xe và nhân sự'),
(57, 10, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-02 14:05:00', 'Xe cấp cứu đã xuất phát'),
(58, 10, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-02 14:15:00', 'Xe đã đến địa điểm đón'),
(59, 10, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-02 14:25:00', 'Đang vận chuyển người bệnh'),
(60, 10, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-02 14:50:00', 'Hoàn thành chuyến cấp cứu'),
(61, 11, 2, NULL, 'CHO_PHAN_CONG', '2026-11-03 08:20:00', 'Khởi tạo chuyến cấp cứu'),
(62, 11, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-03 08:23:00', 'Đã phân công xe và nhân sự'),
(63, 11, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-03 08:25:00', 'Xe cấp cứu đã xuất phát'),
(64, 11, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-03 08:35:00', 'Xe đã đến địa điểm đón'),
(65, 11, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-03 08:45:00', 'Đang vận chuyển người bệnh'),
(66, 11, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-03 09:10:00', 'Hoàn thành chuyến cấp cứu'),
(67, 12, 3, NULL, 'CHO_PHAN_CONG', '2026-11-04 15:45:00', 'Khởi tạo chuyến cấp cứu'),
(68, 12, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-04 15:46:00', 'Đã phân công xe và nhân sự'),
(69, 12, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-04 15:50:00', 'Xe cấp cứu đã xuất phát'),
(70, 12, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-04 16:00:00', 'Xe đã đến địa điểm đón'),
(71, 12, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-04 16:10:00', 'Đang vận chuyển người bệnh'),
(72, 12, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-04 16:40:00', 'Hoàn thành chuyến cấp cứu'),
(73, 13, 2, NULL, 'CHO_PHAN_CONG', '2026-11-05 10:15:00', 'Khởi tạo chuyến cấp cứu'),
(74, 13, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-05 10:18:00', 'Đã phân công xe và nhân sự'),
(75, 13, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-05 10:20:00', 'Xe cấp cứu đã xuất phát'),
(76, 13, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-05 10:30:00', 'Xe đã đến địa điểm đón'),
(77, 13, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-05 10:40:00', 'Đang vận chuyển người bệnh'),
(78, 13, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-05 11:00:00', 'Hoàn thành chuyến cấp cứu'),
(79, 14, 3, NULL, 'CHO_PHAN_CONG', '2026-11-06 16:00:00', 'Khởi tạo chuyến cấp cứu'),
(80, 14, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-06 16:03:00', 'Đã phân công xe và nhân sự'),
(81, 14, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-06 16:05:00', 'Xe cấp cứu đã xuất phát'),
(82, 14, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-06 16:15:00', 'Xe đã đến địa điểm đón'),
(83, 14, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-06 16:25:00', 'Đang vận chuyển người bệnh'),
(84, 14, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-06 16:50:00', 'Hoàn thành chuyến cấp cứu'),
(85, 15, 2, NULL, 'CHO_PHAN_CONG', '2026-11-08 07:40:00', 'Khởi tạo chuyến cấp cứu'),
(86, 15, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-08 07:43:00', 'Đã phân công xe và nhân sự'),
(87, 15, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-08 07:45:00', 'Xe cấp cứu đã xuất phát'),
(88, 15, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-08 07:55:00', 'Xe đã đến địa điểm đón'),
(89, 15, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-08 08:05:00', 'Đang vận chuyển người bệnh'),
(90, 15, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-08 08:30:00', 'Hoàn thành chuyến cấp cứu'),
(91, 16, 3, NULL, 'CHO_PHAN_CONG', '2026-11-10 14:30:00', 'Khởi tạo chuyến cấp cứu'),
(92, 16, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-10 14:33:00', 'Đã phân công xe và nhân sự'),
(93, 16, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-10 14:35:00', 'Xe cấp cứu đã xuất phát'),
(94, 16, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-10 14:45:00', 'Xe đã đến địa điểm đón'),
(95, 16, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-10 14:55:00', 'Đang vận chuyển người bệnh'),
(96, 16, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-10 15:20:00', 'Hoàn thành chuyến cấp cứu'),
(97, 17, 2, NULL, 'CHO_PHAN_CONG', '2026-11-12 08:10:00', 'Khởi tạo chuyến cấp cứu'),
(98, 17, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-12 08:13:00', 'Đã phân công xe và nhân sự'),
(99, 17, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-12 08:15:00', 'Xe cấp cứu đã xuất phát'),
(100, 17, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-12 08:25:00', 'Xe đã đến địa điểm đón'),
(101, 17, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-12 08:35:00', 'Đang vận chuyển người bệnh'),
(102, 17, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-12 09:00:00', 'Hoàn thành chuyến cấp cứu'),
(103, 18, 3, NULL, 'CHO_PHAN_CONG', '2026-11-14 15:20:00', 'Khởi tạo chuyến cấp cứu'),
(104, 18, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-14 15:21:00', 'Đã phân công xe và nhân sự'),
(105, 18, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-14 15:25:00', 'Xe cấp cứu đã xuất phát'),
(106, 18, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-14 15:35:00', 'Xe đã đến địa điểm đón'),
(107, 18, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-14 15:45:00', 'Đang vận chuyển người bệnh'),
(108, 18, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-14 16:15:00', 'Hoàn thành chuyến cấp cứu'),
(109, 19, 2, NULL, 'CHO_PHAN_CONG', '2026-11-16 09:30:00', 'Khởi tạo chuyến cấp cứu'),
(110, 19, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-16 09:33:00', 'Đã phân công xe và nhân sự'),
(111, 19, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-16 09:35:00', 'Xe cấp cứu đã xuất phát'),
(112, 19, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-16 09:45:00', 'Xe đã đến địa điểm đón'),
(113, 19, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-16 09:55:00', 'Đang vận chuyển người bệnh'),
(114, 19, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-16 10:20:00', 'Hoàn thành chuyến cấp cứu'),
(115, 20, 3, NULL, 'CHO_PHAN_CONG', '2026-11-18 16:10:00', 'Khởi tạo chuyến cấp cứu'),
(116, 20, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-18 16:13:00', 'Đã phân công xe và nhân sự'),
(117, 20, 3, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-18 16:15:00', 'Xe cấp cứu đã xuất phát'),
(118, 20, 3, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-18 16:25:00', 'Xe đã đến địa điểm đón'),
(119, 20, 3, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-18 16:35:00', 'Đang vận chuyển người bệnh'),
(120, 20, 3, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-11-18 17:00:00', 'Hoàn thành chuyến cấp cứu'),
(128, 21, 2, NULL, 'CHO_PHAN_CONG', '2026-11-19 08:30:00', 'Khởi tạo chuyến cấp cứu'),
(129, 21, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-19 08:33:00', 'Đã phân công xe và nhân sự'),
(130, 21, 2, 'DA_PHAN_CONG', 'DA_HUY', '2026-11-19 08:35:00', 'Người liên hệ yêu cầu hủy'),
(131, 22, 3, NULL, 'CHO_PHAN_CONG', '2026-11-20 14:00:00', 'Khởi tạo chuyến cấp cứu'),
(132, 22, 3, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-20 14:03:00', 'Đã phân công xe và nhân sự'),
(133, 22, 3, 'DA_PHAN_CONG', 'DA_HUY', '2026-11-20 14:05:00', 'Người bệnh sử dụng phương tiện khác'),
(134, 23, 2, NULL, 'CHO_PHAN_CONG', '2026-11-21 10:00:00', 'Khởi tạo chuyến cấp cứu'),
(135, 23, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-21 10:03:00', 'Đã phân công xe và nhân sự'),
(136, 23, 2, 'DA_PHAN_CONG', 'DA_HUY', '2026-11-21 10:05:00', 'Không còn nhu cầu hỗ trợ'),
(137, 24, 2, NULL, 'CHO_PHAN_CONG', '2026-11-25 22:50:00', 'Khởi tạo chuyến cấp cứu'),
(138, 24, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-25 22:52:00', 'Đang chờ xuất phát'),
(139, 25, 2, NULL, 'CHO_PHAN_CONG', '2026-11-25 22:30:00', 'Khởi tạo chuyến cấp cứu'),
(140, 25, 2, 'CHO_PHAN_CONG', 'DA_PHAN_CONG', '2026-11-25 22:32:00', 'Đã phân công xe và nhân sự'),
(141, 25, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-11-25 22:35:00', 'Xe cấp cứu đã xuất phát'),
(142, 25, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-11-25 22:45:00', 'Xe đã đến địa điểm đón'),
(143, 25, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-11-25 22:55:00', 'Đang vận chuyển người bệnh'),
(144, 26, 2, NULL, 'DA_PHAN_CONG', '2026-12-04 22:41:44', 'Phân công chuyến cấp cứu #26 cho yêu cầu #28.\nXe cấp cứu: 84A-100.04.\nTài xế: Lê Hoàng Nam.\nNhân viên y tế: Lê Thị Ngọc Anh.\nNgười phân công: Nguyễn Minh Hoàng.'),
(145, 26, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-04 23:14:29', NULL),
(146, 26, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-04 23:14:40', NULL),
(147, 26, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-04 23:14:47', NULL),
(148, 24, 2, 'DA_PHAN_CONG', 'DA_HUY', '2026-12-05 15:40:04', 'Hủy chuyến cấp cứu #24\nLý do: Hủy chuyến'),
(149, 26, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-05 15:41:15', 'Hoàn thành chuyến cấp cứu #26\nYêu cầu: #28\nXe: 84A-100.04 - Bảo trì\nTài xế: Lê Hoàng Nam - Tạm nghỉ\nNhân viên y tế: Lê Thị Ngọc Anh - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(150, 27, 2, NULL, 'DA_PHAN_CONG', '2026-12-17 00:05:52', 'Phân công chuyến cấp cứu #27 cho yêu cầu #29.\nXe cấp cứu: 84A-100.05.\nTài xế: Nguyễn Văn Hùng.\nNhân viên y tế: Nguyễn Thị Thanh Mai.\nNgười phân công: Nguyễn Minh Hoàng.'),
(151, 27, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-17 00:06:24', NULL),
(152, 27, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-17 00:11:39', NULL),
(153, 25, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-17 00:11:47', 'Hoàn thành chuyến cấp cứu #25\nYêu cầu: #25\nXe: 84A-100.01 - Bảo trì\nTài xế: Trần Minh Đức - Tạm nghỉ\nNhân viên y tế: Phạm Hoàng Phúc - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(154, 27, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-17 00:12:39', NULL),
(155, 27, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-17 00:12:50', 'Hoàn thành chuyến cấp cứu #27\nYêu cầu: #29\nXe: 84A-100.05 - Bảo trì\nTài xế: Nguyễn Văn Hùng - Tạm nghỉ\nNhân viên y tế: Nguyễn Thị Thanh Mai - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(156, 28, 2, NULL, 'DA_PHAN_CONG', '2026-12-17 08:54:18', 'Phân công chuyến cấp cứu #28 cho yêu cầu #33.\nXe cấp cứu: 84A-100.03.\nTài xế: Lê Hoàng Nam.\nNhân viên y tế: Huỳnh Quốc Bảo.\nNgười phân công: Nguyễn Minh Hoàng.'),
(157, 28, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-17 08:57:30', NULL),
(158, 28, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-17 16:09:17', NULL),
(159, 28, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-17 16:09:23', NULL),
(160, 28, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-17 16:09:32', 'Hoàn thành chuyến cấp cứu #28\nYêu cầu: #33\nXe: 84A-100.03 - Bảo trì\nTài xế: Lê Hoàng Nam - Tạm nghỉ\nNhân viên y tế: Huỳnh Quốc Bảo - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(161, 29, 2, NULL, 'DA_PHAN_CONG', '2026-12-17 16:11:07', 'Phân công chuyến cấp cứu #29 cho yêu cầu #34.\nXe cấp cứu: 84A-100.04.\nTài xế: Phạm Quốc Thành.\nNhân viên y tế: Đặng Thị Mỹ Linh.\nNgười phân công: Nguyễn Minh Hoàng.'),
(162, 30, 2, NULL, 'DA_PHAN_CONG', '2026-12-21 16:08:49', 'Phân công chuyến cấp cứu #30 cho yêu cầu #35.\nXe cấp cứu: 84A-100.05.\nTài xế: Võ Thanh Bình.\nNhân viên y tế: Phan Minh Tuấn.\nNgười phân công: Nguyễn Minh Hoàng.'),
(163, 29, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-21 16:09:09', NULL),
(164, 30, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-21 16:09:12', NULL),
(165, 29, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-21 16:09:18', NULL),
(166, 30, 2, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-21 16:09:22', NULL),
(167, 29, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-21 16:09:24', NULL),
(168, 30, 2, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-21 16:09:32', NULL),
(169, 30, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-21 16:10:08', 'Hoàn thành chuyến cấp cứu #30\nYêu cầu: #35\nXe: 84A-100.05 - Bảo trì\nTài xế: Võ Thanh Bình - Tạm nghỉ\nNhân viên y tế: Phan Minh Tuấn - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(170, 29, 2, 'DANG_VAN_CHUYEN', 'HOAN_THANH', '2026-12-21 16:10:24', 'Hoàn thành chuyến cấp cứu #29\nYêu cầu: #34\nXe: 84A-100.04 - Bảo trì\nTài xế: Phạm Quốc Thành - Tạm nghỉ\nNhân viên y tế: Đặng Thị Mỹ Linh - Tạm nghỉ\nNgười xác nhận: Nguyễn Minh Hoàng'),
(171, 31, 2, NULL, 'DA_PHAN_CONG', '2026-12-22 21:27:41', 'Phân công chuyến cấp cứu #31 cho yêu cầu #36.\nXe cấp cứu: 84A-100.01.\nTài xế: Nguyễn Văn Hùng.\nNhân viên y tế: Trần Văn Minh.\nNgười phân công: Nguyễn Minh Hoàng.'),
(172, 31, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-22 21:30:11', NULL),
(173, 32, 2, NULL, 'DA_PHAN_CONG', '2026-12-29 09:22:17', 'Phân công chuyến cấp cứu #32 cho yêu cầu #37.\nXe cấp cứu: 84A-100.02.\nTài xế: Trần Minh Đức.\nNhân viên y tế: Nguyễn Thị Thanh Mai.\nNgười phân công: Nguyễn Minh Hoàng.'),
(174, 32, 2, 'DA_PHAN_CONG', 'DANG_DI_CHUYEN', '2026-12-29 09:27:36', NULL),
(175, 32, 5, 'DANG_DI_CHUYEN', 'DA_DEN_NOI', '2026-12-29 09:29:01', 'Tài xế đã xác nhận đến địa điểm đón.'),
(176, 32, 5, 'DA_DEN_NOI', 'DANG_VAN_CHUYEN', '2026-12-29 09:29:30', 'Tài xế đã xác nhận bắt đầu vận chuyển.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhan_vien_dieu_phoi`
--

CREATE TABLE `nhan_vien_dieu_phoi` (
  `ma_nv_dieu_phoi` int(11) NOT NULL,
  `ma_tai_khoan` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `ca_truc` varchar(50) DEFAULT NULL,
  `trang_thai_lam_viec` enum('DANG_TRUC','NGOAI_CA','TAM_NGHI','NGUNG_HOAT_DONG') NOT NULL DEFAULT 'NGOAI_CA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhan_vien_dieu_phoi`
--

INSERT INTO `nhan_vien_dieu_phoi` (`ma_nv_dieu_phoi`, `ma_tai_khoan`, `ho_ten`, `ngay_sinh`, `gioi_tinh`, `so_dien_thoai`, `dia_chi`, `ca_truc`, `trang_thai_lam_viec`) VALUES
(1, 2, 'Nguyễn Minh Hoàng', '1992-05-15', 'NAM', '0900000021', 'Trà Vinh', 'Ca sáng', 'DANG_TRUC'),
(2, 3, 'Trần Thị Ngọc Hân', '1995-09-20', 'NU', '0900000022', 'Càng Long', 'Ca chiều', 'NGOAI_CA'),
(3, 26, 'Nguyễn Minh Hoàng2', '1997-05-12', 'NU', '0900000023', 'Trà Vinh', 'Ca sáng', 'NGOAI_CA');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhan_vien_y_te`
--

CREATE TABLE `nhan_vien_y_te` (
  `ma_nv_y_te` int(11) NOT NULL,
  `ma_tai_khoan` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `chuyen_mon` varchar(100) NOT NULL,
  `trang_thai_lam_viec` enum('SAN_SANG','DANG_THUC_HIEN','TAM_NGHI','NGUNG_HOAT_DONG') NOT NULL DEFAULT 'SAN_SANG'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhan_vien_y_te`
--

INSERT INTO `nhan_vien_y_te` (`ma_nv_y_te`, `ma_tai_khoan`, `ho_ten`, `ngay_sinh`, `gioi_tinh`, `so_dien_thoai`, `dia_chi`, `chuyen_mon`, `trang_thai_lam_viec`) VALUES
(1, 14, 'Nguyễn Thị Thanh Mai', '1993-04-12', 'NU', '0900000011', 'Trà Vinh', 'Bác sĩ cấp cứu', 'DANG_THUC_HIEN'),
(2, 15, 'Trần Văn Minh', '1990-06-15', 'NAM', '0900000012', 'Càng Long', 'Bác sĩ cấp cứu', 'DANG_THUC_HIEN'),
(3, 16, 'Lê Thị Ngọc Anh', '1995-08-20', 'NU', '0900000013', 'Tiểu Cần', 'Điều dưỡng', 'SAN_SANG'),
(4, 17, 'Phạm Hoàng Phúc', '1992-03-18', 'NAM', '0900000014', 'Cầu Kè', 'Điều dưỡng', 'SAN_SANG'),
(5, 18, 'Võ Thị Kim Ngân', '1996-11-25', 'NU', '0900000015', 'Châu Thành', 'Điều dưỡng', 'SAN_SANG'),
(6, 19, 'Huỳnh Quốc Bảo', '1991-07-09', 'NAM', '0900000016', 'Trà Cú', 'Bác sĩ cấp cứu', 'SAN_SANG'),
(7, 20, 'Đặng Thị Mỹ Linh', '1997-02-14', 'NU', '0900000017', 'Cầu Ngang', 'Điều dưỡng', 'SAN_SANG'),
(8, 21, 'Phan Minh Tuấn', '1994-09-22', 'NAM', '0900000018', 'Duyên Hải', 'Kỹ thuật viên cấp cứu', 'SAN_SANG'),
(9, 22, 'Bùi Thị Thu Hà', '1995-12-10', 'NU', '0900000019', 'Trà Vinh', 'Điều dưỡng', 'SAN_SANG'),
(10, 23, 'Ngô Thành Đạt', '1993-05-16', 'NAM', '0900000020', 'Tiểu Cần', 'Kỹ thuật viên cấp cứu', 'SAN_SANG'),
(11, 25, 'Trần Thị Ngọc Ánh', '1998-06-15', 'NU', '0900000011', 'Trà Vinh', 'Điều dưỡng', 'SAN_SANG');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phan_cong`
--

CREATE TABLE `phan_cong` (
  `ma_phan_cong` int(11) NOT NULL,
  `ma_chuyen` int(11) NOT NULL,
  `ma_xe` int(11) NOT NULL,
  `ma_tai_xe` int(11) NOT NULL,
  `ma_nv_y_te` int(11) NOT NULL,
  `ma_nv_dieu_phoi` int(11) NOT NULL,
  `thoi_gian_phan_cong` datetime NOT NULL DEFAULT current_timestamp(),
  `trang_thai_phan_cong` enum('DANG_HIEU_LUC','DA_THAY_THE','HOAN_THANH','DA_HUY') NOT NULL DEFAULT 'DANG_HIEU_LUC',
  `ghi_chu` text DEFAULT NULL,
  `thoi_gian_xac_nhan_tai_xe` datetime DEFAULT NULL,
  `thoi_gian_xac_nhan_y_te` datetime DEFAULT NULL,
  `thoi_gian_tai_xe_bao_hoan_thanh` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phan_cong`
--

INSERT INTO `phan_cong` (`ma_phan_cong`, `ma_chuyen`, `ma_xe`, `ma_tai_xe`, `ma_nv_y_te`, `ma_nv_dieu_phoi`, `thoi_gian_phan_cong`, `trang_thai_phan_cong`, `ghi_chu`, `thoi_gian_xac_nhan_tai_xe`, `thoi_gian_xac_nhan_y_te`, `thoi_gian_tai_xe_bao_hoan_thanh`) VALUES
(1, 1, 1, 1, 1, 1, '2026-10-19 08:03:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(2, 2, 2, 2, 2, 1, '2026-10-20 09:18:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(3, 3, 3, 3, 3, 2, '2026-10-21 14:23:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(4, 4, 4, 4, 4, 1, '2026-10-23 07:33:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(5, 5, 5, 5, 5, 2, '2026-10-25 15:13:00', 'HOAN_THANH', 'Phân công thay thế', NULL, NULL, NULL),
(6, 6, 1, 1, 6, 1, '2026-10-26 10:03:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(7, 7, 2, 2, 7, 2, '2026-10-28 16:33:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(8, 8, 3, 3, 8, 1, '2026-10-30 08:48:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(9, 9, 4, 4, 9, 1, '2026-11-01 09:03:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(10, 10, 5, 5, 10, 2, '2026-11-02 14:03:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(11, 11, 1, 1, 1, 1, '2026-11-03 08:23:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(12, 12, 2, 2, 2, 2, '2026-11-04 15:48:00', 'HOAN_THANH', 'Phân công thay thế', NULL, NULL, NULL),
(13, 13, 3, 3, 3, 1, '2026-11-05 10:18:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(14, 14, 4, 4, 4, 2, '2026-11-06 16:03:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(15, 15, 5, 5, 5, 1, '2026-11-08 07:43:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(16, 16, 1, 1, 6, 2, '2026-11-10 14:33:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(17, 17, 2, 2, 7, 1, '2026-11-12 08:13:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(18, 18, 3, 3, 8, 2, '2026-11-14 15:23:00', 'HOAN_THANH', 'Phân công thay thế', NULL, NULL, NULL),
(19, 19, 4, 4, 9, 1, '2026-11-16 09:33:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(20, 20, 5, 5, 10, 2, '2026-11-18 16:13:00', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(21, 21, 1, 1, 1, 1, '2026-11-19 08:33:00', 'DA_HUY', 'Người liên hệ yêu cầu hủy', NULL, NULL, NULL),
(22, 22, 2, 2, 2, 2, '2026-11-20 14:03:00', 'DA_HUY', 'Người bệnh sử dụng phương tiện khác', NULL, NULL, NULL),
(23, 23, 3, 3, 3, 1, '2026-11-21 10:03:00', 'DA_HUY', 'Không còn nhu cầu hỗ trợ', NULL, NULL, NULL),
(24, 24, 1, 1, 1, 1, '2026-11-25 22:52:00', 'DA_HUY', 'Đang chờ xuất phát', NULL, NULL, NULL),
(25, 25, 2, 2, 2, 1, '2026-11-25 22:32:00', 'DA_THAY_THE', 'Đang vận chuyển người bệnh', NULL, NULL, NULL),
(26, 5, 1, 1, 1, 2, '2026-10-25 15:11:00', 'DA_THAY_THE', 'Thay đổi xe cấp cứu', NULL, NULL, NULL),
(27, 12, 2, 3, 2, 2, '2026-11-04 15:46:00', 'DA_THAY_THE', 'Thay đổi tài xế', NULL, NULL, NULL),
(28, 18, 3, 3, 7, 2, '2026-11-14 15:21:00', 'DA_THAY_THE', 'Thay đổi nhân viên y tế', NULL, NULL, NULL),
(29, 26, 4, 3, 3, 1, '2026-12-04 22:41:44', 'HOAN_THANH', 'Mẫu', NULL, NULL, NULL),
(30, 25, 2, 2, 4, 1, '2026-12-05 15:21:48', 'DA_THAY_THE', 'Thay thế phân công #25\nLý do: cho phù hợp\n\n--------------------\nBÁO CÁO TÌNH TRẠNG XE\nThời gian: 05/12/2026 21:33:15\nTài xế: Trần Minh Đức (#2)\nXe: 84A-100.02\nTình trạng cũ: Bình thường\nTình trạng báo cáo: Cần kiểm tra\nNội dung: kiểm tra', NULL, NULL, NULL),
(31, 25, 1, 2, 4, 1, '2026-12-05 21:35:52', 'HOAN_THANH', 'Thay thế phân công #30\nLý do: thay đổi xe mới', NULL, NULL, NULL),
(32, 27, 5, 1, 1, 1, '2026-12-17 00:05:52', 'HOAN_THANH', 'BÁO CÁO TÌNH TRẠNG XE\nThời gian: 17/12/2026 00:10:30\nTài xế: Nguyễn Văn Hùng (#1)\nXe: 84A-100.05\nTình trạng cũ: Bình thường\nTình trạng báo cáo: Cần kiểm tra\nNội dung: hue', NULL, NULL, NULL),
(33, 28, 3, 3, 6, 1, '2026-12-17 08:54:18', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(34, 29, 4, 4, 7, 1, '2026-12-17 16:11:07', 'HOAN_THANH', NULL, '2026-12-21 16:06:54', '2026-12-21 16:05:34', NULL),
(35, 30, 5, 5, 8, 1, '2026-12-21 16:08:49', 'HOAN_THANH', NULL, NULL, NULL, NULL),
(36, 31, 1, 1, 2, 1, '2026-12-22 21:27:41', 'DANG_HIEU_LUC', 'tranh thru lên\n\n--------------------\nBÁO CÁO TÌNH TRẠNG XE\nThời gian: 22/12/2026 21:28:51\nTài xế: Nguyễn Văn Hùng (#1)\nXe: 84A-100.01\nTình trạng cũ: Bình thường\nTình trạng báo cáo: Bình thường\nNội dung: Xe còn ổn\n\n--------------------\nBÁO CÁO TÌNH TRẠNG XE\nThời gian: 22/12/2026 21:31:01\nTài xế: Nguyễn Văn Hùng (#1)\nXe: 84A-100.01\nTình trạng cũ: Bình thường\nTình trạng báo cáo: Bình thường\nNội dung: hui\n\n--------------------\nBÁO CÁO TÌNH TRẠNG XE\nThời gian: 22/12/2026 21:31:19\nTài xế: Nguyễn Văn Hùng (#1)\nXe: 84A-100.01\nTình trạng cũ: Bình thường\nTình trạng báo cáo: Cần kiểm tra\nNội dung: h', '2026-12-22 21:28:24', '2026-12-22 21:28:04', NULL),
(37, 32, 2, 2, 1, 1, '2026-12-29 09:22:17', 'DANG_HIEU_LUC', NULL, '2026-12-29 09:26:35', '2026-12-29 09:26:10', '2026-12-29 09:29:46');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `ma_tai_khoan` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `vai_tro` enum('QUAN_TRI_VIEN','NHAN_VIEN_DIEU_PHOI','TAI_XE','NHAN_VIEN_Y_TE') NOT NULL,
  `trang_thai_tai_khoan` enum('HOAT_DONG','BI_KHOA') NOT NULL DEFAULT 'HOAT_DONG',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`ma_tai_khoan`, `ten_dang_nhap`, `mat_khau`, `email`, `vai_tro`, `trang_thai_tai_khoan`, `ngay_tao`) VALUES
(1, 'admin', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'admin@example.com', 'QUAN_TRI_VIEN', 'HOAT_DONG', '2026-11-25 23:17:31'),
(2, 'dieuphoi01', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'dieuphoi01@example.com', 'NHAN_VIEN_DIEU_PHOI', 'HOAT_DONG', '2026-11-25 23:17:31'),
(3, 'dieuphoi02', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'dieuphoi02@example.com', 'NHAN_VIEN_DIEU_PHOI', 'HOAT_DONG', '2026-11-25 23:17:31'),
(4, 'taixe01', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'taixe01@example.com', 'TAI_XE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(5, 'taixe02', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'taixe02@example.com', 'TAI_XE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(6, 'taixe03', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'taixe03@example.com', 'TAI_XE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(7, 'taixe04', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'taixe04@example.com', 'TAI_XE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(8, 'taixe05', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'taixe05@example.com', 'TAI_XE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(14, 'yte01', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte01@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(15, 'yte02', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte02@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(16, 'yte03', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte03@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(17, 'yte04', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte04@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(18, 'yte05', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte05@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(19, 'yte06', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte06@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(20, 'yte07', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte07@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(21, 'yte08', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte08@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(22, 'yte09', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte09@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(23, 'yte10', '$2y$12$CI36cNbB9Rq9scUHi82E7.iiYOIrqgLv7B7PX4xItFaKemzOQoAgq', 'yte10@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-25 23:17:31'),
(24, 'taixe07', '$2y$12$hP0DIWxskRepWiauWiVRr.jWfcJ/xOXJexCTCwxR.BSK901fSnjz2', '110123059@st.tvu.edu.vn', 'TAI_XE', 'HOAT_DONG', '2026-11-27 00:35:42'),
(25, 'yte11', '$2y$12$Z1kRddEqwHZ7WZ6YKKdr6u6syF3.GiJ8IxJ2pwHOszE9mmiwD.yfC', 'yte11@example.com', 'NHAN_VIEN_Y_TE', 'HOAT_DONG', '2026-11-27 11:04:20'),
(26, 'dieuphoi03', '$2y$12$BLipCIHRmcJj0sXk.PObJO7QhyX1iLwarDsBY0anXckQI40UE9ZXK', 'dieuphoi03@example.com', 'NHAN_VIEN_DIEU_PHOI', 'HOAT_DONG', '2026-11-28 10:13:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_xe`
--

CREATE TABLE `tai_xe` (
  `ma_tai_xe` int(11) NOT NULL,
  `ma_tai_khoan` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('NAM','NU','KHAC') DEFAULT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `so_gplx` varchar(20) NOT NULL,
  `hang_gplx` varchar(10) NOT NULL,
  `trang_thai_lam_viec` enum('SAN_SANG','DANG_THUC_HIEN','TAM_NGHI','NGUNG_HOAT_DONG') NOT NULL DEFAULT 'SAN_SANG'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_xe`
--

INSERT INTO `tai_xe` (`ma_tai_xe`, `ma_tai_khoan`, `ho_ten`, `ngay_sinh`, `gioi_tinh`, `so_dien_thoai`, `dia_chi`, `so_gplx`, `hang_gplx`, `trang_thai_lam_viec`) VALUES
(1, 4, 'Nguyễn Văn Hùng', '1988-05-12', 'NAM', '0900000001', 'Trà Vinh', 'DEMO-GPLX001', 'C', 'DANG_THUC_HIEN'),
(2, 5, 'Trần Minh Đức', '1992-08-20', 'NAM', '0900000002', 'Càng Long', 'DEMO-GPLX002', 'C', 'DANG_THUC_HIEN'),
(3, 6, 'Lê Hoàng Nam', '1990-03-15', 'NAM', '0900000003', 'Tiểu Cần', 'DEMO-GPLX003', 'C', 'SAN_SANG'),
(4, 7, 'Phạm Quốc Thành', '1985-11-10', 'NAM', '0900000004', 'Cầu Kè', 'DEMO-GPLX004', 'C', 'SAN_SANG'),
(5, 8, 'Võ Thanh Bình', '1995-07-25', 'NAM', '09000000055', 'Châu Thành', 'DEMO-GPLX005', 'C', 'SAN_SANG'),
(6, 24, 'Lê Quốc Tuấn2', '2005-06-29', 'NAM', '0347543033', 'Trà Vinh2', 'DEMO-GPLX006', 'C', 'SAN_SANG');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `ma_thong_bao` int(11) NOT NULL,
  `ma_tai_khoan` int(11) NOT NULL,
  `ma_phan_cong` int(11) NOT NULL,
  `loai_thong_bao` varchar(50) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `thoi_gian_tao` datetime NOT NULL DEFAULT current_timestamp(),
  `thoi_gian_doc` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thong_bao`
--

INSERT INTO `thong_bao` (`ma_thong_bao`, `ma_tai_khoan`, `ma_phan_cong`, `loai_thong_bao`, `tieu_de`, `noi_dung`, `thoi_gian_tao`, `thoi_gian_doc`) VALUES
(1, 7, 34, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #29. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-17 16:11:07', '2026-12-17 16:12:13'),
(2, 20, 34, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #29. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-17 16:11:07', '2026-12-17 16:19:11'),
(3, 2, 34, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Nhân viên y tế Đặng Thị Mỹ Linh đã xác nhận tham gia chuyến cấp cứu #29.', '2026-12-21 16:05:34', '2026-12-22 21:15:21'),
(4, 2, 34, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Tài xế Phạm Quốc Thành đã xác nhận tham gia chuyến cấp cứu #29.', '2026-12-21 16:06:54', '2026-12-22 21:15:20'),
(5, 2, 34, 'DU_XAC_NHAN', 'Đã đủ xác nhận tham gia', 'Chuyến #29 đã đủ 2/2 xác nhận tham gia. Điều phối viên có thể kiểm tra và bắt đầu chuyến cấp cứu.', '2026-12-21 16:06:54', '2026-12-22 21:15:22'),
(6, 8, 35, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #30. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-21 16:08:49', NULL),
(7, 21, 35, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #30. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-21 16:08:49', NULL),
(8, 4, 36, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #31. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-22 21:27:41', '2026-12-22 21:28:17'),
(9, 15, 36, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #31. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-22 21:27:41', NULL),
(10, 2, 36, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Nhân viên y tế Trần Văn Minh đã xác nhận tham gia chuyến cấp cứu #31.', '2026-12-22 21:28:04', '2026-12-22 21:30:00'),
(11, 2, 36, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Tài xế Nguyễn Văn Hùng đã xác nhận tham gia chuyến cấp cứu #31.', '2026-12-22 21:28:24', '2026-12-22 21:29:59'),
(12, 2, 36, 'DU_XAC_NHAN', 'Đã đủ xác nhận tham gia', 'Chuyến #31 đã đủ 2/2 xác nhận tham gia. Điều phối viên có thể kiểm tra và bắt đầu chuyến cấp cứu.', '2026-12-22 21:28:24', '2026-12-22 21:29:58'),
(13, 4, 36, 'BAT_DAU_CHUYEN', 'Chuyến cấp cứu đã bắt đầu', 'Nhân viên điều phối đã bắt đầu chuyến cấp cứu #31. Vui lòng thực hiện nhiệm vụ được giao.', '2026-12-22 21:30:11', '2026-12-22 21:31:05'),
(14, 15, 36, 'BAT_DAU_CHUYEN', 'Chuyến cấp cứu đã bắt đầu', 'Nhân viên điều phối đã bắt đầu chuyến cấp cứu #31. Vui lòng thực hiện nhiệm vụ được giao.', '2026-12-22 21:30:11', NULL),
(15, 5, 37, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #32. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-29 09:22:17', NULL),
(16, 14, 37, 'PHAN_CONG_MOI', 'Nhiệm vụ cấp cứu mới', 'Bạn được phân công thực hiện chuyến cấp cứu #32. Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ.', '2026-12-29 09:22:17', NULL),
(17, 2, 37, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Nhân viên y tế Nguyễn Thị Thanh Mai đã xác nhận tham gia chuyến cấp cứu #32.', '2026-12-29 09:26:10', NULL),
(18, 2, 37, 'XAC_NHAN_THAM_GIA', 'Nhân sự đã xác nhận nhiệm vụ', 'Tài xế Trần Minh Đức đã xác nhận tham gia chuyến cấp cứu #32.', '2026-12-29 09:26:35', NULL),
(19, 2, 37, 'DU_XAC_NHAN', 'Đã đủ xác nhận tham gia', 'Chuyến #32 đã đủ 2/2 xác nhận tham gia. Điều phối viên có thể kiểm tra và bắt đầu chuyến cấp cứu.', '2026-12-29 09:26:35', NULL),
(20, 5, 37, 'BAT_DAU_CHUYEN', 'Chuyến cấp cứu đã bắt đầu', 'Nhân viên điều phối đã bắt đầu chuyến cấp cứu #32. Vui lòng thực hiện nhiệm vụ được giao.', '2026-12-29 09:27:36', NULL),
(21, 14, 37, 'BAT_DAU_CHUYEN', 'Chuyến cấp cứu đã bắt đầu', 'Nhân viên điều phối đã bắt đầu chuyến cấp cứu #32. Vui lòng thực hiện nhiệm vụ được giao.', '2026-12-29 09:27:36', NULL),
(22, 2, 37, 'DEN_NOI', 'Xe cấp cứu đã đến điểm đón', 'Chuyến cấp cứu #32: Tài xế đã xác nhận đến địa điểm đón.', '2026-12-29 09:29:01', NULL),
(23, 2, 37, 'VAN_CHUYEN', 'Xe cấp cứu bắt đầu vận chuyển', 'Chuyến cấp cứu #32: Tài xế đã xác nhận bắt đầu vận chuyển.', '2026-12-29 09:29:30', NULL),
(24, 2, 37, 'TAI_XE_BAO_HOAN_THANH', 'Tài xế đã báo hoàn thành nhiệm vụ', 'Chuyến cấp cứu #32 đã được tài xế báo hoàn thành và trở về. Vui lòng kiểm tra và xác nhận hoàn trả nguồn lực.', '2026-12-29 09:29:46', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xe_cap_cuu`
--

CREATE TABLE `xe_cap_cuu` (
  `ma_xe` int(11) NOT NULL,
  `bien_so_xe` varchar(20) NOT NULL,
  `loai_xe` varchar(100) NOT NULL,
  `hang_xe` varchar(50) DEFAULT NULL,
  `nam_san_xuat` year(4) DEFAULT NULL,
  `tinh_trang_ky_thuat` enum('BINH_THUONG','CAN_KIEM_TRA','HU_HONG') NOT NULL DEFAULT 'BINH_THUONG',
  `trang_thai_xe` enum('SAN_SANG','DANG_THUC_HIEN','BAO_TRI','NGUNG_HOAT_DONG') NOT NULL DEFAULT 'SAN_SANG',
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xe_cap_cuu`
--

INSERT INTO `xe_cap_cuu` (`ma_xe`, `bien_so_xe`, `loai_xe`, `hang_xe`, `nam_san_xuat`, `tinh_trang_ky_thuat`, `trang_thai_xe`, `mo_ta`) VALUES
(1, '84A-100.01', 'Xe cấp cứu tiêu chuẩn', 'Toyota', '2022', 'CAN_KIEM_TRA', 'DANG_THUC_HIEN', 'Trang thiết bị cấp cứu cơ bản'),
(2, '84A-100.02', 'Xe cấp cứu chuyên dụng', 'Ford', '2023', 'BINH_THUONG', 'DANG_THUC_HIEN', 'Trang bị bình oxy và thiết bị hỗ trợ cấp cứu'),
(3, '84A-100.03', 'Xe cấp cứu tiêu chuẩn', 'Hyundai', '2021', 'BINH_THUONG', 'NGUNG_HOAT_DONG', 'Phục vụ vận chuyển người bệnh'),
(4, '84A-100.04', 'Xe cấp cứu chuyên dụng', 'Toyota', '2024', 'BINH_THUONG', 'NGUNG_HOAT_DONG', 'Trang thiết bị cấp cứu đầy đủ'),
(5, '84A-100.05', 'Xe cấp cứu tiêu chuẩn', 'Ford', '2020', 'BINH_THUONG', 'SAN_SANG', 'Đang kiểm tra và bảo dưỡng định kỳ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_cau_cap_cuu`
--

CREATE TABLE `yeu_cau_cap_cuu` (
  `ma_yeu_cau` int(11) NOT NULL,
  `ma_nv_dieu_phoi` int(11) NOT NULL,
  `nguoi_lien_he` varchar(100) NOT NULL,
  `sdt_lien_he` varchar(15) NOT NULL,
  `nguoi_can_ho_tro` varchar(100) DEFAULT NULL,
  `dia_diem_don` varchar(255) NOT NULL,
  `tinh_trang_ban_dau` text NOT NULL,
  `muc_do_uu_tien` enum('THAP','TRUNG_BINH','CAO','KHAN_CAP') NOT NULL,
  `thoi_gian_tiep_nhan` datetime NOT NULL DEFAULT current_timestamp(),
  `trang_thai_yeu_cau` enum('CHO_PHAN_CONG','DA_PHAN_CONG','DANG_THUC_HIEN','HOAN_THANH','DA_HUY') NOT NULL DEFAULT 'CHO_PHAN_CONG',
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `yeu_cau_cap_cuu`
--

INSERT INTO `yeu_cau_cap_cuu` (`ma_yeu_cau`, `ma_nv_dieu_phoi`, `nguoi_lien_he`, `sdt_lien_he`, `nguoi_can_ho_tro`, `dia_diem_don`, `tinh_trang_ban_dau`, `muc_do_uu_tien`, `thoi_gian_tiep_nhan`, `trang_thai_yeu_cau`, `ghi_chu`) VALUES
(1, 1, 'Nguyễn Văn An', '0900000101', 'Nguyễn Văn Bình', 'Trà Vinh', 'Khó thở', 'CAO', '2026-10-19 08:00:00', 'HOAN_THANH', NULL),
(2, 1, 'Trần Thị Lan', '0900000102', 'Trần Văn Minh', 'Càng Long', 'Đau ngực', 'CAO', '2026-10-20 09:15:00', 'HOAN_THANH', NULL),
(3, 2, 'Lê Văn Hải', '0900000103', 'Lê Thị Hoa', 'Tiểu Cần', 'Ngất xỉu', 'KHAN_CAP', '2026-10-21 14:20:00', 'HOAN_THANH', NULL),
(4, 1, 'Phạm Thị Hồng', '0900000104', 'Phạm Văn Nam', 'Cầu Kè', 'Chấn thương chân', 'TRUNG_BINH', '2026-10-23 07:30:00', 'HOAN_THANH', NULL),
(5, 2, 'Võ Minh Tuấn', '0900000105', 'Võ Văn Hùng', 'Châu Thành', 'Tai nạn giao thông', 'KHAN_CAP', '2026-10-25 15:10:00', 'HOAN_THANH', NULL),
(6, 1, 'Huỳnh Thị Mai', '0900000106', 'Huỳnh Văn Đức', 'Trà Cú', 'Sốt cao', 'TRUNG_BINH', '2026-10-26 10:00:00', 'HOAN_THANH', NULL),
(7, 2, 'Đặng Văn Phúc', '0900000107', 'Đặng Thị Linh', 'Cầu Ngang', 'Đau bụng dữ dội', 'CAO', '2026-10-28 16:30:00', 'HOAN_THANH', NULL),
(8, 1, 'Phan Văn Tài', '0900000108', 'Phan Thị Hà', 'Duyên Hải', 'Chóng mặt', 'TRUNG_BINH', '2026-10-30 08:45:00', 'HOAN_THANH', NULL),
(9, 1, 'Bùi Văn Long', '0900000109', 'Bùi Thị Hạnh', 'Trà Vinh', 'Chấn thương do té ngã', 'CAO', '2026-11-01 09:00:00', 'HOAN_THANH', NULL),
(10, 2, 'Ngô Thị Thảo', '0900000110', 'Ngô Văn Dũng', 'Tiểu Cần', 'Khó thở', 'KHAN_CAP', '2026-11-02 14:00:00', 'HOAN_THANH', NULL),
(11, 1, 'Nguyễn Minh Tâm', '0900000111', 'Nguyễn Thị Cúc', 'Càng Long', 'Hỗ trợ vận chuyển bệnh nhân', 'THAP', '2026-11-03 08:20:00', 'HOAN_THANH', NULL),
(12, 2, 'Trần Văn Sơn', '0900000112', 'Trần Thị Hương', 'Cầu Kè', 'Đau ngực', 'CAO', '2026-11-04 15:45:00', 'HOAN_THANH', NULL),
(13, 1, 'Lê Thị Nhung', '0900000113', 'Lê Văn Thành', 'Châu Thành', 'Ngất xỉu', 'KHAN_CAP', '2026-11-05 10:15:00', 'HOAN_THANH', NULL),
(14, 2, 'Phạm Văn Lộc', '0900000114', 'Phạm Thị Nga', 'Trà Cú', 'Chấn thương tay', 'TRUNG_BINH', '2026-11-06 16:00:00', 'HOAN_THANH', NULL),
(15, 1, 'Võ Thị Yến', '0900000115', 'Võ Văn Khánh', 'Cầu Ngang', 'Tai nạn lao động', 'CAO', '2026-11-08 07:40:00', 'HOAN_THANH', NULL),
(16, 2, 'Huỳnh Minh Khoa', '0900000116', 'Huỳnh Thị An', 'Duyên Hải', 'Sốt cao', 'TRUNG_BINH', '2026-11-10 14:30:00', 'HOAN_THANH', NULL),
(17, 1, 'Đặng Thị Tuyết', '0900000117', 'Đặng Văn Lâm', 'Trà Vinh', 'Khó thở', 'KHAN_CAP', '2026-11-12 08:10:00', 'HOAN_THANH', NULL),
(18, 2, 'Phan Quốc Huy', '0900000118', 'Phan Thị Liên', 'Tiểu Cần', 'Chấn thương do té ngã', 'CAO', '2026-11-14 15:20:00', 'HOAN_THANH', NULL),
(19, 1, 'Bùi Thị Hằng', '0900000119', 'Bùi Văn Phong', 'Càng Long', 'Hỗ trợ vận chuyển bệnh nhân', 'THAP', '2026-11-16 09:30:00', 'HOAN_THANH', NULL),
(20, 2, 'Ngô Minh Hiếu', '0900000120', 'Ngô Thị Loan', 'Cầu Kè', 'Đau bụng', 'TRUNG_BINH', '2026-11-18 16:10:00', 'HOAN_THANH', NULL),
(21, 1, 'Nguyễn Văn Kiên', '0900000121', 'Nguyễn Thị Dung', 'Châu Thành', 'Chấn thương nhẹ', 'TRUNG_BINH', '2026-11-19 08:30:00', 'DA_HUY', NULL),
(22, 2, 'Trần Thị Kim', '0900000122', 'Trần Văn Tùng', 'Trà Cú', 'Hỗ trợ vận chuyển bệnh nhân', 'THAP', '2026-11-20 14:00:00', 'DA_HUY', NULL),
(23, 1, 'Lê Quốc Anh', '0900000123', 'Lê Thị Thủy', 'Cầu Ngang', 'Chóng mặt', 'TRUNG_BINH', '2026-11-21 10:00:00', 'DA_HUY', NULL),
(24, 1, 'Phạm Minh Nhật', '0900000124', 'Phạm Văn Tín', 'Trà Vinh', 'Đau bụng', 'TRUNG_BINH', '2026-11-25 22:50:00', 'DA_HUY', NULL),
(25, 1, 'Võ Văn Khang', '0900000125', 'Võ Thị Ngọc', 'Tiểu Cần', 'Tai nạn giao thông', 'KHAN_CAP', '2026-11-25 22:30:00', 'HOAN_THANH', NULL),
(26, 1, 'Huỳnh Văn Vũ', '0900000126', 'Huỳnh Thị Hòa', 'Càng Long', 'Hỗ trợ vận chuyển bệnh nhân', 'THAP', '2026-11-25 22:55:00', 'DA_HUY', 'THÔNG TIN HỦY YÊU CẦU\nNgười thực hiện: Nguyễn Minh Hoàng (dieuphoi01)\nMã tài khoản: 2\nThời gian: 17/12/2026 00:12:25\nLý do: hủy'),
(27, 1, 'Đặng Minh Trí', '0900000127', 'Đặng Thị Trang', 'Cầu Kè', 'Chấn thương chân', 'TRUNG_BINH', '2026-11-25 23:00:00', 'DA_HUY', 'THÔNG TIN HỦY YÊU CẦU\nNgười thực hiện: Nguyễn Minh Hoàng (dieuphoi01)\nMã tài khoản: 2\nThời gian: 17/12/2026 00:12:33\nLý do: Hủy'),
(28, 1, 'Phan Văn Thắng', '0900000128', 'Phan Thị Hiền', 'Châu Thành', 'Đau ngực', 'KHAN_CAP', '2026-11-25 23:02:00', 'HOAN_THANH', NULL),
(29, 1, 'Bùi Minh Quân', '0900000129', 'Bùi Thị Khánh Vy', 'Trà Vinh', 'Khó thở', 'CAO', '2026-11-25 23:04:00', 'HOAN_THANH', NULL),
(30, 2, 'Ngô Văn Lợi', '0900000130', 'Ngô Thị Mỹ', 'Duyên Hải', 'Hỗ trợ vận chuyển bệnh nhân', 'THAP', '2026-11-24 15:00:00', 'DA_HUY', NULL),
(31, 1, 'Nguyễn Văn An ( mẫu_)', '0900000031', 'Nguyễn Văn Bình ( mẫu)', 'Cổng chính Trường Đại học Trà Vinh', 'yếu trong người, nhứt đầu', 'KHAN_CAP', '2026-12-01 21:56:00', 'DA_HUY', 'THÔNG TIN HỦY YÊU CẦU\nNgười thực hiện: Nguyễn Minh Hoàng (dieuphoi01)\nMã tài khoản: 2\nThời gian: 05/12/2026 15:39:37\nLý do: Yêu Cầu hủy'),
(32, 1, 'Người liên hệ thử hủy', '0900000032', 'Người hỗ trợ mẫu', 'Địa điểm kiểm thử', 'Tình huống cấp cứu giả lập', 'TRUNG_BINH', '2026-12-03 22:53:00', 'DA_HUY', 'Kiểm thử chức năng hủy yêu cầu\n\nTHÔNG TIN HỦY YÊU CẦU\nNgười thực hiện: Nguyễn Minh Hoàng (dieuphoi01)\nMã tài khoản: 2\nThời gian: 03/12/2026 22:53:44\nLý do: Người liên hệ thông báo không còn nhu cầu sử dụng xe cấp cứu. Dữ liệu kiểm thử chức năng hủy yêu cầu.'),
(33, 1, 'Lê Quốc Tuấn', '0347543022', 'Test', 'Số 125, Hòa Thuận, Vĩnh Long', 'nhức đầu, ngất xĩu', 'CAO', '2026-12-17 08:52:45', 'HOAN_THANH', NULL),
(34, 1, 'Lê Quốc Tuấn', '0347543022', 'Test', 'Số 125, Hòa Thuận, Vĩnh Long', 'Nhức đầu', 'KHAN_CAP', '2026-12-17 16:10:42', 'HOAN_THANH', NULL),
(35, 1, 'test', '0900000033', 'Người hỗ trợ mẫu', 'Địa điểm kiểm thử', 'test', 'CAO', '2026-12-21 16:08:36', 'HOAN_THANH', NULL),
(36, 1, 'Lê Quốc Tuấn', '0347543022', 'Test', 'Số 125, Hòa Thuận, Vĩnh Long', 'test', 'CAO', '2026-12-22 21:27:02', 'DANG_THUC_HIEN', NULL),
(37, 1, 'Lê Quốc Tuấn', '034754302', 'Người hỗ trợ mẫu', 'Hòa Thuận, Trà Vinh Vĩnh Long', 'Nhức đầu', 'CAO', '2026-12-29 09:21:07', 'DANG_THUC_HIEN', NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chuyen_cap_cuu`
--
ALTER TABLE `chuyen_cap_cuu`
  ADD PRIMARY KEY (`ma_chuyen`),
  ADD UNIQUE KEY `ma_yeu_cau` (`ma_yeu_cau`);

--
-- Chỉ mục cho bảng `lich_su_dieu_phoi`
--
ALTER TABLE `lich_su_dieu_phoi`
  ADD PRIMARY KEY (`ma_lich_su_dp`),
  ADD KEY `ma_chuyen` (`ma_chuyen`),
  ADD KEY `ma_phan_cong` (`ma_phan_cong`),
  ADD KEY `ma_nv_dieu_phoi` (`ma_nv_dieu_phoi`);

--
-- Chỉ mục cho bảng `lich_su_trang_thai`
--
ALTER TABLE `lich_su_trang_thai`
  ADD PRIMARY KEY (`ma_lich_su_tt`),
  ADD KEY `ma_chuyen` (`ma_chuyen`),
  ADD KEY `ma_tai_khoan` (`ma_tai_khoan`);

--
-- Chỉ mục cho bảng `nhan_vien_dieu_phoi`
--
ALTER TABLE `nhan_vien_dieu_phoi`
  ADD PRIMARY KEY (`ma_nv_dieu_phoi`),
  ADD UNIQUE KEY `ma_tai_khoan` (`ma_tai_khoan`);

--
-- Chỉ mục cho bảng `nhan_vien_y_te`
--
ALTER TABLE `nhan_vien_y_te`
  ADD PRIMARY KEY (`ma_nv_y_te`),
  ADD UNIQUE KEY `ma_tai_khoan` (`ma_tai_khoan`);

--
-- Chỉ mục cho bảng `phan_cong`
--
ALTER TABLE `phan_cong`
  ADD PRIMARY KEY (`ma_phan_cong`),
  ADD KEY `ma_chuyen` (`ma_chuyen`),
  ADD KEY `ma_xe` (`ma_xe`),
  ADD KEY `ma_tai_xe` (`ma_tai_xe`),
  ADD KEY `ma_nv_y_te` (`ma_nv_y_te`),
  ADD KEY `ma_nv_dieu_phoi` (`ma_nv_dieu_phoi`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`ma_tai_khoan`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `tai_xe`
--
ALTER TABLE `tai_xe`
  ADD PRIMARY KEY (`ma_tai_xe`),
  ADD UNIQUE KEY `ma_tai_khoan` (`ma_tai_khoan`),
  ADD UNIQUE KEY `so_gplx` (`so_gplx`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`ma_thong_bao`),
  ADD KEY `fk_tb_phan_cong` (`ma_phan_cong`),
  ADD KEY `idx_tb_tai_khoan_doc` (`ma_tai_khoan`,`thoi_gian_doc`,`thoi_gian_tao`);

--
-- Chỉ mục cho bảng `xe_cap_cuu`
--
ALTER TABLE `xe_cap_cuu`
  ADD PRIMARY KEY (`ma_xe`),
  ADD UNIQUE KEY `bien_so_xe` (`bien_so_xe`);

--
-- Chỉ mục cho bảng `yeu_cau_cap_cuu`
--
ALTER TABLE `yeu_cau_cap_cuu`
  ADD PRIMARY KEY (`ma_yeu_cau`),
  ADD KEY `ma_nv_dieu_phoi` (`ma_nv_dieu_phoi`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chuyen_cap_cuu`
--
ALTER TABLE `chuyen_cap_cuu`
  MODIFY `ma_chuyen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `lich_su_dieu_phoi`
--
ALTER TABLE `lich_su_dieu_phoi`
  MODIFY `ma_lich_su_dp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT cho bảng `lich_su_trang_thai`
--
ALTER TABLE `lich_su_trang_thai`
  MODIFY `ma_lich_su_tt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT cho bảng `nhan_vien_dieu_phoi`
--
ALTER TABLE `nhan_vien_dieu_phoi`
  MODIFY `ma_nv_dieu_phoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nhan_vien_y_te`
--
ALTER TABLE `nhan_vien_y_te`
  MODIFY `ma_nv_y_te` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `phan_cong`
--
ALTER TABLE `phan_cong`
  MODIFY `ma_phan_cong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `ma_tai_khoan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `tai_xe`
--
ALTER TABLE `tai_xe`
  MODIFY `ma_tai_xe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `ma_thong_bao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `xe_cap_cuu`
--
ALTER TABLE `xe_cap_cuu`
  MODIFY `ma_xe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `yeu_cau_cap_cuu`
--
ALTER TABLE `yeu_cau_cap_cuu`
  MODIFY `ma_yeu_cau` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chuyen_cap_cuu`
--
ALTER TABLE `chuyen_cap_cuu`
  ADD CONSTRAINT `chuyen_cap_cuu_ibfk_1` FOREIGN KEY (`ma_yeu_cau`) REFERENCES `yeu_cau_cap_cuu` (`ma_yeu_cau`);

--
-- Các ràng buộc cho bảng `lich_su_dieu_phoi`
--
ALTER TABLE `lich_su_dieu_phoi`
  ADD CONSTRAINT `lich_su_dieu_phoi_ibfk_1` FOREIGN KEY (`ma_chuyen`) REFERENCES `chuyen_cap_cuu` (`ma_chuyen`),
  ADD CONSTRAINT `lich_su_dieu_phoi_ibfk_2` FOREIGN KEY (`ma_phan_cong`) REFERENCES `phan_cong` (`ma_phan_cong`),
  ADD CONSTRAINT `lich_su_dieu_phoi_ibfk_3` FOREIGN KEY (`ma_nv_dieu_phoi`) REFERENCES `nhan_vien_dieu_phoi` (`ma_nv_dieu_phoi`);

--
-- Các ràng buộc cho bảng `lich_su_trang_thai`
--
ALTER TABLE `lich_su_trang_thai`
  ADD CONSTRAINT `lich_su_trang_thai_ibfk_1` FOREIGN KEY (`ma_chuyen`) REFERENCES `chuyen_cap_cuu` (`ma_chuyen`),
  ADD CONSTRAINT `lich_su_trang_thai_ibfk_2` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `tai_khoan` (`ma_tai_khoan`);

--
-- Các ràng buộc cho bảng `nhan_vien_dieu_phoi`
--
ALTER TABLE `nhan_vien_dieu_phoi`
  ADD CONSTRAINT `nhan_vien_dieu_phoi_ibfk_1` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `tai_khoan` (`ma_tai_khoan`);

--
-- Các ràng buộc cho bảng `nhan_vien_y_te`
--
ALTER TABLE `nhan_vien_y_te`
  ADD CONSTRAINT `nhan_vien_y_te_ibfk_1` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `tai_khoan` (`ma_tai_khoan`);

--
-- Các ràng buộc cho bảng `phan_cong`
--
ALTER TABLE `phan_cong`
  ADD CONSTRAINT `phan_cong_ibfk_1` FOREIGN KEY (`ma_chuyen`) REFERENCES `chuyen_cap_cuu` (`ma_chuyen`),
  ADD CONSTRAINT `phan_cong_ibfk_2` FOREIGN KEY (`ma_xe`) REFERENCES `xe_cap_cuu` (`ma_xe`),
  ADD CONSTRAINT `phan_cong_ibfk_3` FOREIGN KEY (`ma_tai_xe`) REFERENCES `tai_xe` (`ma_tai_xe`),
  ADD CONSTRAINT `phan_cong_ibfk_4` FOREIGN KEY (`ma_nv_y_te`) REFERENCES `nhan_vien_y_te` (`ma_nv_y_te`),
  ADD CONSTRAINT `phan_cong_ibfk_5` FOREIGN KEY (`ma_nv_dieu_phoi`) REFERENCES `nhan_vien_dieu_phoi` (`ma_nv_dieu_phoi`);

--
-- Các ràng buộc cho bảng `tai_xe`
--
ALTER TABLE `tai_xe`
  ADD CONSTRAINT `tai_xe_ibfk_1` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `tai_khoan` (`ma_tai_khoan`);

--
-- Các ràng buộc cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `fk_tb_phan_cong` FOREIGN KEY (`ma_phan_cong`) REFERENCES `phan_cong` (`ma_phan_cong`),
  ADD CONSTRAINT `fk_tb_tai_khoan` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `tai_khoan` (`ma_tai_khoan`);

--
-- Các ràng buộc cho bảng `yeu_cau_cap_cuu`
--
ALTER TABLE `yeu_cau_cap_cuu`
  ADD CONSTRAINT `yeu_cau_cap_cuu_ibfk_1` FOREIGN KEY (`ma_nv_dieu_phoi`) REFERENCES `nhan_vien_dieu_phoi` (`ma_nv_dieu_phoi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
