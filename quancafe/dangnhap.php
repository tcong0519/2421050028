<?php
// Câu 13: đăng nhập
session_start();
include 'connect.php';
$loi = "";
if (isset($_POST['user'], $_POST['password'])) {
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $result = mysqli_query($conn, "SELECT * FROM nguoi_dung WHERE ten_dang_nhap='$user' AND mat_khau='$pass'");
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['dangnhap'] = $_POST['user'];
        header("Location: quanly.php");
        exit;
    }
    $loi = "Sai tên đăng nhập hoặc mật khẩu";
}
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<form class="hop" method="POST">
    <h2>Đăng nhập</h2>
    <input type="text" name="user" placeholder="Tên đăng nhập">
    <input type="password" name="password" placeholder="Mật khẩu">
    <button>Đăng nhập</button>
    <p class="loi"><?php echo $loi ?></p>
</form>
