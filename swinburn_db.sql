-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost
-- Thời gian đã tạo: Th12 04, 2026 lúc 03:42 AM
-- Phiên bản máy phục vụ: 10.11.19-MariaDB
-- Phiên bản PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `swinburn_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `about`
--

CREATE TABLE `about` (
  `member_id` int(11) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `project1_contribution` text NOT NULL,
  `project2_contribution` text NOT NULL,
  `quote_original` text NOT NULL,
  `quote_translation` text NOT NULL,
  `quote_language` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `about`
--

INSERT INTO `about` (`member_id`, `member_name`, `project1_contribution`, `project2_contribution`, `quote_original`, `quote_translation`, `quote_language`) VALUES
(1, 'Nguyễn Nguyên Thùy Trâm', 'Developed the Jobs page, including job descriptions and required HTML content.', 'Converted the Jobs page to PHP and retrieved job information from the jobs database table.', 'Học tập là hành trình, không phải đích đến.', 'Learning is a journey, not a destination.', 'vi'),
(2, 'Nguyễn Thanh Tuấn', 'Developed the website stylesheet and created the shared visual design for all pages.', 'Updated and maintained the shared CSS stylesheet for the dynamic PHP website.', 'Thiết kế tốt bắt đầu từ sự thấu hiểu người dùng.', 'Good design begins with understanding users.', 'vi'),
(3, 'Nguyễn Nhật Nam', 'Developed the Apply page and implemented the job application form, provided support for the website stylesheet.', 'Converted the application form to PHP, implemented server-side validation, and saved applications in the eoi database table.', 'Mỗi dòng code là một bước tiến nhỏ.', 'Every line of code is a small step forward.', 'vi'),
(4, 'Nguyễn Duy Mạnh', 'Developed the About page, including team information, member quotes, and accessibility improvements.', 'Created the about database table, inserted member contribution records, and developed about.php to dynamically retrieve and display member information from MySQL.', 'Làm việc nhóm giúp chúng ta học nhanh hơn.', 'Teamwork helps us learn faster.', 'vi'),
(5, 'Moritz Campioni', 'Developed the Home page, including the company introduction and main navigation structure.', 'Converted the Home page to PHP and integrated shared navigation components across the website.', 'Zusammenarbeit macht aus einzelnen Ideen starke Ergebnisse.', 'Collaboration turns individual ideas into strong solutions.', 'de');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `about`
--
ALTER TABLE `about`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
