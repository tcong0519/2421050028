SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS quancafe CHARACTER SET utf8mb4;
USE quancafe;
DROP TABLE IF EXISTS mon, dat_ban, nguoi_dung;

CREATE TABLE mon (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_mon VARCHAR(100) NOT NULL,
    gia INT NOT NULL,
    hinh_anh VARCHAR(255)
);
CREATE TABLE dat_ban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    sdt VARCHAR(10) NOT NULL,
    ngay_den DATE NOT NULL,
    so_nguoi INT NOT NULL,
    khu_vuc VARCHAR(30) NOT NULL
);
CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(30) NOT NULL,
    mat_khau VARCHAR(30) NOT NULL
);

INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau) VALUES ('admin', '123456');
INSERT INTO mon (ten_mon, gia, hinh_anh) VALUES
('Cà phê đen', 20000, ''), ('Cà phê sữa', 25000, ''), ('Bạc xỉu', 30000, ''),
('Trà đào', 35000, ''), ('Trà vải', 35000, ''), ('Sinh tố bơ', 40000, '');
