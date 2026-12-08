<?php 
    include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <li class="muc"><a href="#"><img src="../../anh/logo.svg" alt="" class="logo"></a></li>
                <li class="muc"><a class="lien-ket-muc" href="#" class="lien-ket">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc dang-chon" href="#" class="lien-ket">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#" class="lien-ket">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#" class="lien-ket">Mới & Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#" class="lien-ket">Netflix của tôi</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#" class="lien-ket">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>  
    </nav>
    <div class="chuc-nang">
        <div class="tim-kiem"></div>
        <div class="thong-tin">
            <img  class="avata" src="../../anh/avata.jpg" alt="">
        </div>
    </div>
    </header>
    
    <main>
        <div onclick="xemTrailer()" class="banner">
            <img class="banner-anh" src="../../anh/anh.jpg">
        </div>
        <div style="display: none;" class="banner">
            <iframe class="banner-anh" src="https://www.youtube.com/embed/nm1hA18q_Ws?si=tpI6N_Qiqvz6anMZ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>

        <?php 
            $sqlTheLoai = "SELECT * FROM `the_loai`";
            $danhSachTheLoai = mysqli_query($conn, $sqlTheLoai);
            while ($theLoai = mysqli_fetch_array($danhSachTheLoai)){
                $idTheLoai = $theLoai['id'];
                $sqlPhim = "SELECT p.*, dd.ho_ten, tl.ten_the_loai 
                            FROM phim p
                            LEFT JOIN dao_dien dd ON p.dao_dien_id = dd.id
                            LEFT JOIN phim_the_loai ptl ON p.id = ptl.phim_id
                            LEFT JOIN the_loai tl ON tl.id = ptl.the_loai_id 
                            WHERE tl.id = '$idTheLoai' LIMIT 5";
                $danhSachPhim = mysqli_query($conn, $sqlPhim);
        ?>
        <div class="danh-sach-the-loai">
            <div class="the-loai">
                <h3><?php echo $theLoai['ten_the_loai'] ?></h3>
            </div>
            <div class="danh-sach-phim">
                <div class="phim">
                    <?php while($phim = mysqli_fetch_array($danhSachPhim)){ ?>
                        <div style="width: 18%; text-align: center;">
                            <?php 
                                if(!empty($phim['poster'])){
                                    $url = "../bai13/" . $phim['poster'];
                                }
                                else{
                                    $url = "../../anh/not_found.png";
                                }
                            ?>
                            <img class="phim-poster" style="width: 100%;" src="../<?php echo $url ?>" alt="">
                            <p><?php echo $phim['ten_phim'] ?></p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="danh-sach-the-loai">
                <div class="the-loai">
                    <h3>Nhân vật</h3>

                </div>
                <div class="danh-sach-nhan-vat">
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>
                    <div class="nhan-vat">
                        <img src="../../anh/phim1 (1).png" alt="">
                    </div>      
                </div>
            </div>
    </main>
    <footer>
            <!-- khối lien ket -->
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
    <script src="script.js"></script>
</body>
</html>