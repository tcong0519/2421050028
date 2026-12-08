<?php
// Dùng chung cho các trang quản lý: chưa đăng nhập thì đuổi ra
session_start();
if (!isset($_SESSION['dangnhap'])) {
    header("Location: dangnhap.php");
    exit;
}
include 'connect.php';
