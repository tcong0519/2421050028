<?php
    include 'connect.php';

    $id = 0;
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    // Lấy thông tin phim và tên đạo diễn
    $sql = "SELECT p.*, dd.ho_ten AS ten_dao_dien
            FROM phim p
            LEFT JOIN dao_dien dd ON p.dao_dien_id = dd.id
            WHERE p.id = '$id'";
    $ketQua = mysqli_query($conn, $sql);
    $phim = mysqli_fetch_assoc($ketQua);

    // Lấy thể loại của phim
    $tenTheLoai = "";
    if ($phim) {
        $sqlTl = "SELECT tl.ten_the_loai
                  FROM phim_the_loai ptl
                  LEFT JOIN the_loai tl ON ptl.the_loai_id = tl.id
                  WHERE ptl.phim_id = '$id'";
        $kqTl = mysqli_query($conn, $sqlTl);
        while ($rowTl = mysqli_fetch_array($kqTl)) {
            if ($tenTheLoai == "") {
                $tenTheLoai = $rowTl['ten_the_loai'];
            } else {
                $tenTheLoai = $tenTheLoai . ", " . $rowTl['ten_the_loai'];
            }
        }
    }

    // Lấy diễn viên của phim
    $tenDienVien = "";
    if ($phim) {
        $sqlDv = "SELECT dv.ho_ten
                  FROM phim_dien_vien pdv
                  LEFT JOIN dien_vien dv ON pdv.dien_vien_id = dv.id
                  WHERE pdv.phim_id = '$id'";
        $kqDv = mysqli_query($conn, $sqlDv);
        while ($rowDv = mysqli_fetch_array($kqDv)) {
            if ($tenDienVien == "") {
                $tenDienVien = $rowDv['ho_ten'];
            } else {
                $tenDienVien = $tenDienVien . ", " . $rowDv['ho_ten'];
            }
        }
    }

    // Đường dẫn poster
    $posterSrc = "../../anh/not_found.png";
    if ($phim && !empty($phim['poster'])) {
        $posterSrc = "../" . $phim['poster'];
    }

    // Chuyển link YouTube sang link nhúng embed bằng strpos và str_replace
    $trailerUrl = "";
    if ($phim && !empty($phim['trailer'])) {
        $trailerUrl = $phim['trailer'];
        if (strpos($trailerUrl, "watch?v=") !== false) {
            $trailerUrl = str_replace("watch?v=", "embed/", $trailerUrl);
        }
        if (strpos($trailerUrl, "youtu.be/") !== false) {
            $trailerUrl = str_replace("youtu.be/", "www.youtube.com/embed/", $trailerUrl);
        }
    }
    if ($trailerUrl == "" || $trailerUrl == "https://youtube.com") {
        $trailerUrl = "https://www.youtube.com/embed/nm1hA18q_Ws";
    }

    // Lấy các phim khác
    $sqlKhac = "SELECT * FROM phim WHERE id != '$id' ORDER BY id DESC LIMIT 5";
    $kqKhac = mysqli_query($conn, $sqlKhac);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết phim</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .khung-chi-tiet {
            width: 90%;
            margin: 25px auto;
        }
        .container {
            display: flex;
            gap: 30px;
            background-color: #3a3645;
            padding: 25px;
            border-radius: 16px;
            align-items: flex-start;
        }
        .trai {
            width: 30%;
        }
        .trai img {
            width: 100%;
            height: 360px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
        }
        .phai {
            width: 70%;
        }
        .phai h2 {
            margin-top: 0;
            font-size: 28px;
            color: white;
        }
        .phai p {
            margin: 10px 0;
            color: #e2e2e8;
        }
        .nhan-tuoi {
            background-color: #e50914;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
        }
        .nhom-nut {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        .nut-xem {
            background-color: #e50914;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .nut-xem:hover {
            background-color: #b80710;
        }
        .nut-quay-lai {
            background-color: #4E4B52;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
        }
        .nut-quay-lai:hover {
            background-color: gray;
        }
        .khu-xem-phim {
            margin-top: 30px;
            background-color: #23202b;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #4E4B52;
        }
        .thanh-xem-phim {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background-color: #1a1821;
            border-bottom: 1px solid #4E4B52;
        }
        .nut-tap {
            display: flex;
            gap: 8px;
        }
        .nut-tap button {
            background-color: #4E4B52;
            color: white;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .nut-tap .dang-phat {
            background-color: #e50914;
        }
        .trailer {
            background-color: black;
        }
        .trailer iframe {
            width: 100%;
            height: 520px;
            border: 0;
            display: block;
        }
    </style>
</head>
<body>
    <header>
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <li class="muc"><a href="index.php"><img src="../../anh/logo.svg" alt="" class="logo"></a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc dang-chon" href="index.php">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php">Mới & Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php">Netflix của tôi</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <div class="thong-tin">
                <img class="avata" src="../../anh/avata.jpg" alt="">
            </div>
        </div>
    </header>

    <main class="khung-chi-tiet">
        <?php if ($phim) { ?>
            <div class="container">
                <div class="trai">
                    <img src="<?php echo $posterSrc; ?>" alt="Poster phim">
                </div>
                <div class="phai">
                    <h2><?php echo $phim['ten_phim']; ?></h2>
                    <p><b>Thể loại:</b> <?php if ($tenTheLoai != "") { echo $tenTheLoai; } else { echo "Đang cập nhật"; } ?></p>
                    <p><b>Quốc gia:</b> <?php if (!empty($phim['quoc_gia'])) { echo $phim['quoc_gia']; } else { echo "Đang cập nhật"; } ?></p>
                    <p><b>Năm phát hành:</b> <?php if (!empty($phim['nam'])) { echo $phim['nam']; } else { echo "Đang cập nhật"; } ?></p>
                    <p><b>Độ tuổi:</b> <span class="nhan-tuoi"><?php echo $phim['do_tuoi']; ?>+</span></p>
                    <p><b>Đạo diễn:</b> <?php if (!empty($phim['ten_dao_dien'])) { echo $phim['ten_dao_dien']; } else { echo "Đang cập nhật"; } ?></p>
                    <p><b>Diễn viên:</b> <?php if ($tenDienVien != "") { echo $tenDienVien; } else { echo "Đang cập nhật"; } ?></p>
                    <p><b>Giới thiệu:</b> <?php if (!empty($phim['mo_ta'])) { echo $phim['mo_ta']; } else { echo "Đang cập nhật"; } ?></p>

                    <div class="nhom-nut">
                        <a href="#thanhXemPhim" class="nut-xem" onclick="phatNgay()">▶ Xem phim ngay</a>
                        <a href="index.php" class="nut-quay-lai">← Quay lại trang chủ</a>
                    </div>
                </div>
            </div>

            <div class="khu-xem-phim" id="thanhXemPhim">
                <div class="thanh-xem-phim">
                    <b>Đang xem: <?php echo $phim['ten_phim']; ?></b>
                    <div class="nut-tap">
                        <button type="button" class="dang-phat" onclick="phatNgay()">Tập Full / Trailer</button>
                        <button type="button" onclick="batTatKhungVideo()" id="nutAnHien">Ẩn khung phát</button>
                    </div>
                </div>

                <div class="trailer" id="khungVideo">
                    <iframe id="trinhPhat" src="<?php echo $trailerUrl; ?>" allowfullscreen></iframe>
                </div>
            </div>

            <div class="danh-sach-the-loai" style="width: 100%; margin-top: 35px;">
                <div class="the-loai">
                    <h3>Có thể bạn muốn xem</h3>
                </div>
                <div class="phim">
                    <?php while ($pk = mysqli_fetch_array($kqKhac)) { ?>
                        <div style="width: 18%; text-align: center;">
                            <a href="chitietphim.php?id=<?php echo $pk['id']; ?>" style="text-decoration: none; color: white;">
                                <?php
                                    if (!empty($pk['poster'])) {
                                        $urlKhac = "../" . $pk['poster'];
                                    } else {
                                        $urlKhac = "../../anh/not_found.png";
                                    }
                                ?>
                                <img class="phim-poster" style="width: 100%;" src="<?php echo $urlKhac; ?>" alt="">
                                <p><?php echo $pk['ten_phim']; ?></p>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="container">
                <div>
                    <h2>Không tìm thấy thông tin phim!</h2>
                    <br>
                    <a href="index.php" class="nut-quay-lai">← Quay lại trang chủ</a>
                </div>
            </div>
        <?php } ?>
    </main>

    <footer>
        <div class="footer-lien-ket">
            <div class="ket-muc">
                <a href="#">Mô tả âm thanh</a>
                <a href="#">Việc làm</a>
                <a href="#">Tùy chọn cookie</a>
            </div>
            <div class="ket-muc">
                <a href="#">Thẻ quà tặng</a>
                <a href="#">Điều khoản sử dụng</a>
                <a href="#">Thông tin doanh nghiệp</a>
            </div>
            <div class="ket-muc">
                <a href="#">Quan hệ với nhà đầu tư</a>
                <a href="#">Thông báo pháp lý</a>
            </div>
        </div>
        <p class="copyright">@ 1997-2026 Netflix, Inc.</p>
    </footer>

    <script>
        var linkGoc = "<?php echo $trailerUrl; ?>";

        function phatNgay() {
            var khung = document.getElementById("khungVideo");
            var nut = document.getElementById("nutAnHien");
            var trinhPhat = document.getElementById("trinhPhat");
            khung.style.display = "block";
            nut.innerHTML = "Ẩn khung phát";
            trinhPhat.src = linkGoc + "?autoplay=1";
        }

        function batTatKhungVideo() {
            var khung = document.getElementById("khungVideo");
            var nut = document.getElementById("nutAnHien");
            if (khung.style.display == "none") {
                khung.style.display = "block";
                nut.innerHTML = "Ẩn khung phát";
            } else {
                khung.style.display = "none";
                nut.innerHTML = "Hiện khung phát";
            }
        }
    </script>
</body>
</html>
