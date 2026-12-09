CREATE DATABASE IF NOT EXISTS `nguyentanhieu_mydb1` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `nguyentanhieu_mydb1`;

-- --------------------------------------------------------
-- Bảng students (Trang 3)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `studentcode` VARCHAR(20) DEFAULT NULL,
  `fullname` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `studentcode` (`studentcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thêm sinh viên (Trang 5, 6)
-- Ban đầu thêm SV001, SV002, SV003, SV004, SV005
-- Sau đó Cập nhật SV001, và Xóa SV002
INSERT INTO `students` (`studentcode`, `fullname`, `phone`, `gender`) VALUES
('SV001', 'Trần Văn A', '0987654321', 'Nam'),
('SV003', 'Lê Thị C', '0912345678', 'Nữ'),
('SV004', 'Phạm Văn D', '0923456789', 'Nam'),
('SV005', 'Nguyễn Thị E', '0934567890', 'Nữ');

-- --------------------------------------------------------
-- Bảng courses (Trang 6)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_code` VARCHAR(20) NOT NULL,
  `course_name` VARCHAR(100) NOT NULL,
  `credits` INT NOT NULL,
  `tuition_fee` DECIMAL(10,0) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thêm học phần và Cập nhật, Xóa theo trang 7
-- Thêm 5 học phần
-- Cập nhật tuition_fee của PHP101 thành 1000000 (wait, trang 7 nói "thành 1000000" ở tiêu đề nhưng câu SQL bên dưới ghi là = 2700000. Tôi sẽ để 2700000 theo SQL)
-- Xóa học phần WEB201
INSERT INTO `courses` (`course_code`, `course_name`, `credits`, `tuition_fee`) VALUES
('PHP101', 'PHP MySQL', 3, 2700000),
('DB301', 'Cơ sở dữ liệu', 3, 2200000),
('JAVA101', 'Lập trình Java', 4, 3000000),
('NET201', '.NET C#', 3, 2800000);