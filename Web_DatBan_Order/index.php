<?php
    ob_start();
    session_start();
    if(!isset($_SESSION['dangnhap']) && $_SESSION['dangnhap'] =="thanhcong"){
        header("Location: dangnhap.php");
    }
    include 'connect.php';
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
        <a href="#" class="ten-quan">QUÁN CÀ PHÊ GÓC NHỎ</a>
        <ul class="danh-sach-muc">
            <li><a href="#">Trang chủ</a></li>
            <li><a href="#">Thực đơn</a></li>
            <li><a href="#">Khuyến mãi</a></li>
            <li><a href="#">Liên hệ</a></li>
            <button type="button" onclick="doiCheDo()">Sáng / Tối</button>
        </ul>
        
    </nav>
    <div class="banner">
        <h2 class="chao">Chào buổi sáng!</h2>
        <p>Mở cửa 7:00 - 22:00 mỗi ngày</p>
    </div>
    <main>
        <div class="trai">
            <form class="order" action="index.php" method="post" onclick="kiemTraForm()">
               <h2>Đặt Bàn</h2> 
               <p>Họ tên</p>
               <input type="text" placeholder="Nhập họ tên" id="hoTen">
               <p>Số điện thoại</p>
               <input type="text" placeholder="Nhập số điện thoại" id="sdt">
               <p>Ngày đến</p>
               <input type="date" id="ngayDen">
               <p>Số người</p>
               <select>
                 <option>1 người</option>
                 <option>2 người</option>
                 <option>3 người</option>
                 <option>4 người</option>
                 <option>5 người</option>
                 <option>6 người</option>
               </select>
               <p>Khu vực</p>
               Trong nhà<input type="radio" name="khuVuc" name="Trong nhà">
               Sân<input type="radio" name="khuVuc" name="Sân">
               <br>
               <button>Đặt bàn</button>
            </form>
        </div>
        <div class="phai">
            <h2>Món nổi bật</h2>
            <p id="gioHang">Đã chọn 0 món, giá 0đ</p>
            <div class="danh-sach-mon">
                <div class="mon">
                <img src="../anh/no_img_tintuc.png">
                <p class="ten-mon">Cà phê đen</p>
                <p class="gia">20.000đ</p>
                <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
                <div class="mon">
                    <img src="../anh/no_img_tintuc.png">
                    <p class="ten-mon">Cà phê đen</p>
                    <p class="gia">20.000đ</p>
                    <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
                <div class="mon">
                    <img src="../anh/no_img_tintuc.png">
                    <p class="ten-mon">Cà phê đen</p>
                    <p class="gia">20.000đ</p>
                    <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
            </div>

            <div class="danh-sach-mon">
                <div class="mon">
                    <img src="../anh/no_img_tintuc.png">
                    <p class="ten-mon">Cà phê đen</p>
                    <p class="gia">20.000đ</p>
                    <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
                <div class="mon">
                    <img src="../anh/no_img_tintuc.png">
                    <p class="ten-mon">Cà phê đen</p>
                    <p class="gia">20.000đ</p>
                    <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
                <div class="mon">
                    <img src="../anh/no_img_tintuc.png">
                    <p class="ten-mon">Cà phê đen</p>
                    <p class="gia">20.000đ</p>
                    <button type="submit" onclick="datMon(20000)">Đặt món</button>
                </div>
                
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