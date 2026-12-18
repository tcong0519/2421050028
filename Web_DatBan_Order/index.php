<?php
include 'connect.php';

// Câu 12: Xử lý lưu thông tin đặt bàn vào bảng dat_ban
if (isset($_POST['btn_datban'])) {
    $ho_ten = $_POST['ho_ten'];
    $sdt = $_POST['sdt'];
    $ngay_den = $_POST['ngay_den'];
    $so_nguoi = $_POST['so_nguoi'];
    $khu_vuc = $_POST['khu_vuc'];

    $sql = "INSERT INTO dat_ban (ho_ten, sdt, ngay_den, so_nguoi, khu_vuc) 
            VALUES ('$ho_ten', '$sdt', '$ngay_den', '$so_nguoi', '$khu_vuc')";
            
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Đặt bàn thành công!');</script>";
    } else {
        echo "<script>alert('Lỗi đặt bàn: " . mysqli_error($conn) . "');</script>";
    }
}

// Câu 11: Lấy 6 món từ bảng mon
$result_mon = mysqli_query($conn, "SELECT * FROM mon LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quán cà phê góc nhỏ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="danh-muc">
        <a href="index.php" class="ten-quan">QUÁN CÀ PHÊ GÓC NHỎ</a>
        <ul class="danh-sach-muc">
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="#thuc-don">Thực đơn</a></li>
            <li><a href="#khuyen-mai">Khuyến mãi</a></li>
            <li><a href="quanly.php">Quản lý</a></li>
            <li><button type="button" class="btn-theme" onclick="doiCheDo()">Sáng / Tối</button></li>
        </ul>
    </nav>
    <div class="banner">
        <h2 class="chao">Chào buổi sáng!</h2>
        <p>Mở cửa 7:00 - 22:00 mỗi ngày</p>
    </div>
    <main>
        <div class="trai">
            <form class="order" action="index.php" method="post" onsubmit="return kiemTraForm()">
            <h2>Đặt Bàn</h2> 
            <p>Họ tên</p>
            <input type="text" name="ho_ten" placeholder="Nhập họ tên" id="hoTen">
            
            <p>Số điện thoại</p>
            <input type="text" name="sdt" placeholder="Nhập số điện thoại" id="sdt">
            
            <p>Ngày đến</p>
            <input type="date" name="ngay_den" id="ngayDen">
            
            <p>Số người</p>
            <select name="so_nguoi">
                <option value="1">1 người</option>
                <option value="2">2 người</option>
                <option value="3">3 người</option>
                <option value="4">4 người</option>
                <option value="5">5 người</option>
                <option value="6">6 người</option>
            </select>
            
            <p>Khu vực</p>
            Trong nhà <input type="radio" name="khu_vuc" value="Trong nhà" checked>
            Sân <input type="radio" name="khu_vuc" value="Sân">
            <br>
            <button type="submit" name="btn_datban">Đặt bàn</button>
            </form>
        </div>
        <div class="phai">
            <h2>Món nổi bật</h2>
            <p id="gioHang">Đã chọn 0 món, giá 0đ</p>
            <div class="danh-sach-mon">
                <?php while ($row = mysqli_fetch_assoc($result_mon)) { ?>
                    <div class="mon">
                        <img src="../anh/<?php echo $row['hinh_anh']; ?>" alt="<?php echo $row['ten_mon']; ?>">
                        <p class="ten-mon"><?php echo $row['ten_mon']; ?></p>
                        <p class="gia"><?php echo number_format($row['gia'], 0, ',', '.'); ?>đ</p>
                        <button type="button" onclick="datMon(<?php echo $row['gia']; ?>)">Đặt món</button>
                    </div>
                <?php } ?>
            </div>

            <table class="bang-giam-gia">
                <tr>
                    <th>Ngày</th>
                    <th colspan="2">Giờ khuyến mãi</th>
                    <th>Giảm</th>
                </tr>
                <tr>
                    <td>Thứ 2</td>
                    <td>7:00</td>
                    <td>9:00</td>
                    <td rowspan="2">10%</td>
                </tr>
                <tr>
                    <td>Thứ 3</td>
                    <td>14:00</td>
                    <td>16:00</td>
                </tr>
            </table>
        </div>
    </main>
    <footer>
        © 2026 Quán Cà Phê Góc Nhỏ
    </footer>
    <script src="script.js"></script>
</body>
</html>