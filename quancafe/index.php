<?php
include 'connect.php';

// Câu 12: lưu đặt bàn
$loi = "";
$thongBao = "";
if (isset($_POST['hoTen'], $_POST['sdt'], $_POST['ngayDen'], $_POST['soNguoi'], $_POST['khuVuc'])) {
    $hoTen = mysqli_real_escape_string($conn, trim($_POST['hoTen']));
    $sdt = mysqli_real_escape_string($conn, trim($_POST['sdt']));
    $ngayDen = mysqli_real_escape_string($conn, $_POST['ngayDen']);
    $soNguoi = (int)$_POST['soNguoi'];
    $khuVuc = mysqli_real_escape_string($conn, $_POST['khuVuc']);

    if ($hoTen != "" && preg_match('/^0[0-9]{9}$/', $sdt) && $ngayDen != "") {
        mysqli_query($conn, "INSERT INTO dat_ban (ho_ten, sdt, ngay_den, so_nguoi, khu_vuc)
                             VALUES ('$hoTen', '$sdt', '$ngayDen', $soNguoi, '$khuVuc')");
        header("Location: index.php?ok=1");   // tránh F5 gửi lại form
        exit;
    }
    $loi = "Thông tin không hợp lệ";
}
if (isset($_GET['ok'])) $thongBao = "Đặt bàn thành công!";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quán Cà Phê Góc Nhỏ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <b>QUÁN CÀ PHÊ GÓC NHỎ</b>
    <div class="menu">
        <a href="index.php">Trang chủ</a>
        <a href="#thucDon">Thực đơn</a>
        <a href="#khuyenMai">Khuyến mãi</a>
        <a href="#lienHe">Liên hệ</a>
        <button type="button" onclick="doiCheDo()">Sáng / Tối</button>
    </div>
</nav>

<div class="banner">
    <h1 id="loiChao">Chào bạn!</h1>
    <span>Mở cửa 7:00 - 22:00 mỗi ngày</span>
</div>

<main>
    <aside>
        <h2>Đặt bàn</h2>
        <form action="index.php" method="POST" onsubmit="return kiemTra()">
            Họ tên <input type="text" name="hoTen" id="hoTen" placeholder="Nhập họ tên">
            Số điện thoại <input type="text" name="sdt" id="sdt" placeholder="Nhập số điện thoại">
            Ngày đến <input type="date" name="ngayDen" id="ngayDen">
            Số người
            <select name="soNguoi">
                <?php for ($i = 1; $i <= 6; $i++) { ?>
                    <option value="<?php echo $i ?>"><?php echo $i ?> người</option>
                <?php } ?>
            </select>
            <p>Khu vực:
                <label><input type="radio" name="khuVuc" value="Trong nhà" checked> Trong nhà</label>
                <label><input type="radio" name="khuVuc" value="Sân"> Sân</label>
            </p>
            <button>Đặt bàn</button>
        </form>
        <p class="loi" id="loi"><?php echo $loi ?></p>
        <p class="ok"><?php echo $thongBao ?></p>
    </aside>

    <section>
        <h2 id="thucDon">Món nổi bật</h2>
        <p id="gioHang">Đã chọn: 0 món, tổng 0đ</p>
        <div class="ds">
            <?php
            // Câu 11: lấy món từ database
            $result = mysqli_query($conn, "SELECT * FROM mon LIMIT 6");
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="card">
                    <?php if (!empty($row['hinh_anh'])) { ?>
                        <img class="img" src="<?php echo htmlspecialchars($row['hinh_anh']) ?>" alt="">
                    <?php } else { ?>
                        <div class="img">Ảnh</div>
                    <?php } ?>
                    <b><?php echo htmlspecialchars($row['ten_mon']) ?></b>
                    <p><?php echo number_format($row['gia'], 0, ',', '.') ?>đ</p>
                    <button type="button" onclick="datMon(<?php echo $row['gia'] ?>)">Đặt món</button>
                </div>
            <?php } ?>
        </div>

        <table id="khuyenMai">
            <tr><th>Ngày</th><th colspan="2">Giờ khuyến mãi</th><th>Giảm</th></tr>
            <tr><td>Thứ 2</td><td>7:00</td><td>9:00</td><td rowspan="2">10%</td></tr>
            <tr><td>Thứ 3</td><td>14:00</td><td>16:00</td></tr>
        </table>
    </section>
</main>

<footer id="lienHe">© 2026 Quán Cà Phê Góc Nhỏ</footer>
<script src="script.js"></script>
</body>
</html>
