<?php
$loi = "";
$thongBao = "";

// Xóa ảnh Logo hoặc Banner khi bấm gỡ
if (isset($_GET['xoa_logo'])) {
    mysqli_query($conn, "UPDATE cai_dat SET logo = '' WHERE id = 1");
    header("Location: admin.php?page_layout=giaodien&ok=1");
    exit;
}
if (isset($_GET['xoa_banner'])) {
    mysqli_query($conn, "UPDATE cai_dat SET banner = '' WHERE id = 1");
    header("Location: admin.php?page_layout=giaodien&ok=1");
    exit;
}

if (isset($_POST['tenQuan'])) {
    $tenQuan = mysqli_real_escape_string($conn, trim($_POST['tenQuan']));
    $loaiQuan = mysqli_real_escape_string($conn, trim($_POST['loaiQuan']));
    $moTa = mysqli_real_escape_string($conn, trim($_POST['moTa']));
    $diaChi = mysqli_real_escape_string($conn, trim($_POST['diaChi']));
    $sdtLienHe = mysqli_real_escape_string($conn, trim($_POST['sdtLienHe']));
    $mauNen = mysqli_real_escape_string($conn, trim($_POST['mauNen']));
    $mauChuDao = mysqli_real_escape_string($conn, trim($_POST['mauChuDao']));

    $logoMoi = $caiDat['logo'];
    $bannerMoi = $caiDat['banner'];

    // Upload Logo mới nếu Admin chọn file
    if (isset($_FILES["fileLogo"]) && $_FILES["fileLogo"]["name"] != "") {
        $duongDanLogo = "upload/logo_" . time() . "_" . basename($_FILES["fileLogo"]["name"]);
        $duoiLogo = strtolower(pathinfo($duongDanLogo, PATHINFO_EXTENSION));
        if ($duoiLogo == "jpg" || $duoiLogo == "jpeg" || $duoiLogo == "png" || $duoiLogo == "gif" || $duoiLogo == "svg" || $duoiLogo == "webp") {
            if (move_uploaded_file($_FILES["fileLogo"]["tmp_name"], $duongDanLogo)) {
                $logoMoi = $duongDanLogo;
            }
        } else {
            $loi = "File Logo phải là ảnh (JPG, PNG, GIF, SVG, WEBP)!";
        }
    }

    // Upload Banner mới nếu Admin chọn file
    if ($loi == "" && isset($_FILES["fileBanner"]) && $_FILES["fileBanner"]["name"] != "") {
        $duongDanBanner = "upload/banner_" . time() . "_" . basename($_FILES["fileBanner"]["name"]);
        $duoiBanner = strtolower(pathinfo($duongDanBanner, PATHINFO_EXTENSION));
        if ($duoiBanner == "jpg" || $duoiBanner == "jpeg" || $duoiBanner == "png" || $duoiBanner == "gif" || $duoiBanner == "webp") {
            if (move_uploaded_file($_FILES["fileBanner"]["tmp_name"], $duongDanBanner)) {
                $bannerMoi = $duongDanBanner;
            }
        } else {
            $loi = "File Banner phải là ảnh (JPG, PNG, GIF, WEBP)!";
        }
    }

    if ($loi == "") {
        if ($tenQuan != "") {
            $logoSql = mysqli_real_escape_string($conn, $logoMoi);
            $bannerSql = mysqli_real_escape_string($conn, $bannerMoi);
            $sqlCapNhat = "UPDATE cai_dat 
                           SET ten_quan = '$tenQuan',
                               loai_quan = '$loaiQuan',
                               mo_ta = '$moTa',
                               dia_chi = '$diaChi',
                               sdt_lien_he = '$sdtLienHe',
                               logo = '$logoSql',
                               banner = '$bannerSql',
                               mau_nen = '$mauNen',
                               mau_chu_dao = '$mauChuDao'
                           WHERE id = 1";
            if (mysqli_query($conn, $sqlCapNhat)) {
                header("Location: admin.php?page_layout=giaodien&ok=1");
                exit;
            } else {
                $loi = "Lưu cài đặt thất bại!";
            }
        } else {
            $loi = "Vui lòng nhập Tên quán!";
        }
    }
}

if (isset($_GET['ok'])) {
    $thongBao = "Đã lưu thay đổi giao diện trang chủ thành công!";
}

$kqMoi = mysqli_query($conn, "SELECT * FROM cai_dat WHERE id = 1");
$caiDat = mysqli_fetch_assoc($kqMoi);
?>

<div class="hop">
    <h2>Thiết Lập Giao Diện Trang Chủ (Logo, Banner & Màu Nền Background)</h2>
    <p style="color: #666; font-size: 14px;">
        Mọi thay đổi tại đây sẽ cập nhật trực tiếp ra trang khách hàng <b>index.php</b> để dùng phù hợp cho cả Quán Cafe lẫn Quán Ăn.
    </p>

    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
    <?php if ($thongBao != "") { ?>
        <p class="ok"><?php echo $thongBao; ?></p>
    <?php } ?>

    <div style="display: flex; gap: 24px; flex-wrap: wrap; align-items: flex-start;">
        <!-- Cột trái: Form cài đặt -->
        <form action="admin.php?page_layout=giaodien" method="POST" enctype="multipart/form-data" style="flex: 1; min-width: 320px;">
            <b>Tên quán hiển thị:</b>
            <input type="text" name="tenQuan" id="oTenQuan" value="<?php echo htmlspecialchars($caiDat['ten_quan']); ?>" oninput="xemTruocGiaoDien()">

            <b>Mô hình quán:</b>
            <select name="loaiQuan">
                <option value="Quán Cafe & Đồ Uống" <?php if ($caiDat['loai_quan'] == 'Quán Cafe & Đồ Uống') echo 'selected'; ?>>Quán Cafe & Đồ Uống</option>
                <option value="Quán Trà Sữa & Nước Ép" <?php if ($caiDat['loai_quan'] == 'Quán Trà Sữa & Nước Ép') echo 'selected'; ?>>Quán Trà Sữa & Nước Ép</option>
                <option value="Quán Ăn & Nhà Hàng" <?php if ($caiDat['loai_quan'] == 'Quán Ăn & Nhà Hàng') echo 'selected'; ?>>Quán Ăn & Nhà Hàng</option>
                <option value="Quán Cafe & Đồ Ăn" <?php if ($caiDat['loai_quan'] == 'Quán Cafe & Đồ Ăn') echo 'selected'; ?>>Quán Cafe & Đồ Ăn</option>
            </select>

            <b>Lời giới thiệu / Giờ mở cửa trên Banner:</b>
            <input type="text" name="moTa" id="oMoTa" value="<?php echo htmlspecialchars($caiDat['mo_ta']); ?>" oninput="xemTruocGiaoDien()">

            <b>Địa chỉ cuối trang:</b>
            <input type="text" name="diaChi" value="<?php echo htmlspecialchars($caiDat['dia_chi']); ?>">

            <b>Số điện thoại liên hệ:</b>
            <input type="text" name="sdtLienHe" value="<?php echo htmlspecialchars($caiDat['sdt_lien_he']); ?>">

            <div style="display: flex; gap: 16px; margin-bottom: 12px;">
                <div style="flex: 1;">
                    <b>Màu nền trang (Background):</b><br>
                    <input type="color" name="mauNen" id="oMauNen" value="<?php echo htmlspecialchars($caiDat['mau_nen']); ?>" onchange="xemTruocGiaoDien()" style="width: 100%; height: 40px; cursor: pointer; margin-top: 6px;">
                </div>
                <div style="flex: 1;">
                    <b>Màu chủ đạo (Menu & Nút bấm):</b><br>
                    <input type="color" name="mauChuDao" id="oMauChuDao" value="<?php echo htmlspecialchars($caiDat['mau_chu_dao']); ?>" onchange="xemTruocGiaoDien()" style="width: 100%; height: 40px; cursor: pointer; margin-top: 6px;">
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <b>Chọn nhanh bộ màu gợi ý:</b>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 6px;">
                    <button type="button" class="nut" style="background-color: #5a3825;" onclick="chonMauNhanh('#f8f4ee', '#5a3825')">Nâu Quán Cafe</button>
                    <button type="button" class="nut" style="background-color: #b83227;" onclick="chonMauNhanh('#fff5f5', '#b83227')">Đỏ Quán Ăn</button>
                    <button type="button" class="nut" style="background-color: #2e7d32;" onclick="chonMauNhanh('#f1f8e9', '#2e7d32')">Xanh Trà / Matcha</button>
                    <button type="button" class="nut" style="background-color: #d97706;" onclick="chonMauNhanh('#fffbeb', '#d97706')">Cam Đồ Nướng</button>
                    <button type="button" class="nut" style="background-color: #1e3a8a;" onclick="chonMauNhanh('#eff6ff', '#1e3a8a')">Xanh Biển</button>
                </div>
            </div>

            <b>Đổi ảnh Logo:</b>
            <input type="file" name="fileLogo">
            <?php if (!empty($caiDat['logo'])) { ?>
                <p style="font-size: 13px; margin-top: 0;">
                    Đang dùng Logo: <img src="<?php echo htmlspecialchars($caiDat['logo']); ?>" width="36" height="36" style="vertical-align: middle; object-fit: cover; border-radius: 4px;">
                    <a href="admin.php?page_layout=giaodien&xoa_logo=1" style="color: red; margin-left: 8px;">[Gỡ Logo]</a>
                </p>
            <?php } ?>

            <b>Đổi ảnh Banner:</b>
            <input type="file" name="fileBanner">
            <?php if (!empty($caiDat['banner'])) { ?>
                <p style="font-size: 13px; margin-top: 0;">
                    Đang dùng ảnh Banner riêng.
                    <a href="admin.php?page_layout=giaodien&xoa_banner=1" style="color: red; margin-left: 8px;">[Gỡ ảnh Banner]</a>
                </p>
            <?php } ?>

            <button type="submit" class="nut nut-xanh" style="padding: 11px 22px; font-size: 14px;">Lưu Giao Diện</button>
        </form>

        <!-- Cột phải: Khung xem trước trực tiếp -->
        <div style="flex: 1; min-width: 320px;">
            <b>Xem trước giao diện trang chủ:</b>
            <div id="khungXemTruoc" style="margin-top: 8px; border: 2px solid #ccc; border-radius: 10px; overflow: hidden; background-color: <?php echo htmlspecialchars($caiDat['mau_nen']); ?>; padding-bottom: 18px;">
                <div id="xtMenu" style="background-color: <?php echo htmlspecialchars($caiDat['mau_chu_dao']); ?>; color: white; padding: 10px 16px; display: flex; align-items: center; gap: 10px;">
                    <?php if (!empty($caiDat['logo'])) { ?>
                        <img src="<?php echo htmlspecialchars($caiDat['logo']); ?>" width="34" height="34" style="border-radius: 6px; background-color: white; object-fit: cover;">
                    <?php } ?>
                    <b id="xtTenMenu"><?php echo htmlspecialchars($caiDat['ten_quan']); ?></b>
                </div>

                <div id="xtBanner" style="margin: 14px; border-radius: 10px; height: 140px; background-size: cover; background-position: center; overflow: hidden; <?php if (!empty($caiDat['banner'])) { ?>background-image: url('<?php echo htmlspecialchars($caiDat['banner']); ?>');<?php } else { ?>background-color: <?php echo htmlspecialchars($caiDat['mau_chu_dao']); ?>;<?php } ?>">
                    <div style="width: 100%; height: 100%; background-color: rgba(0,0,0,0.45); color: white; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 10px; box-sizing: border-box;">
                        <b id="xtTenBanner" style="font-size: 19px;"><?php echo htmlspecialchars($caiDat['ten_quan']); ?></b>
                        <p id="xtMoTa" style="margin: 6px 0 0; font-size: 13px;"><?php echo htmlspecialchars($caiDat['mo_ta']); ?></p>
                    </div>
                </div>

                <div style="margin: 0 14px; background-color: white; border: 1px solid #ddd; border-radius: 8px; padding: 12px; text-align: center;">
                    <b>Món mẫu trên thực đơn</b>
                    <p style="margin: 6px 0;">30.000đ</p>
                    <button type="button" id="xtNut" style="background-color: <?php echo htmlspecialchars($caiDat['mau_chu_dao']); ?>; color: white; border: none; border-radius: 6px; padding: 8px 18px; font-weight: bold;">+ Chọn món</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function chonMauNhanh(mauNen, mauChuDao) {
    document.getElementById("oMauNen").value = mauNen;
    document.getElementById("oMauChuDao").value = mauChuDao;
    xemTruocGiaoDien();
}

function xemTruocGiaoDien() {
    var mauNen = document.getElementById("oMauNen").value;
    var mauChuDao = document.getElementById("oMauChuDao").value;
    var tenQuan = document.getElementById("oTenQuan").value;
    var moTa = document.getElementById("oMoTa").value;

    document.getElementById("khungXemTruoc").style.backgroundColor = mauNen;
    document.getElementById("xtMenu").style.backgroundColor = mauChuDao;
    document.getElementById("xtNut").style.backgroundColor = mauChuDao;
    document.getElementById("xtTenMenu").innerHTML = tenQuan;
    document.getElementById("xtTenBanner").innerHTML = tenQuan;
    document.getElementById("xtMoTa").innerHTML = moTa;
}
</script>
