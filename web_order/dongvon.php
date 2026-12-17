<?php
$loi = "";
$thongBao = "";

// Cập nhật vốn đầu tư ban đầu
if (isset($_POST['vonBanDau'])) {
    $vonMoi = (int)$_POST['vonBanDau'];
    if ($vonMoi >= 0) {
        mysqli_query($conn, "UPDATE cai_dat SET von_ban_dau = $vonMoi WHERE id = 1");
        header("Location: admin.php?page_layout=dongvon&ok=1");
        exit;
    }
}

// Thêm phiếu Thu hoặc Chi dòng vốn
if (isset($_POST['loai']) && isset($_POST['hangMuc']) && isset($_POST['soTien']) && isset($_POST['noiDung']) && isset($_POST['ngay'])) {
    $loai = ($_POST['loai'] == 'Thu') ? 'Thu' : 'Chi';
    $hangMuc = mysqli_real_escape_string($conn, trim($_POST['hangMuc']));
    $soTien = (int)$_POST['soTien'];
    $noiDung = mysqli_real_escape_string($conn, trim($_POST['noiDung']));
    $ngay = mysqli_real_escape_string($conn, $_POST['ngay']);

    if ($hangMuc != "" && $soTien > 0 && $noiDung != "" && $ngay != "") {
        $sqlThem = "INSERT INTO dong_von (loai, hang_muc, so_tien, noi_dung, ngay)
                    VALUES ('$loai', '$hangMuc', $soTien, '$noiDung', '$ngay')";
        mysqli_query($conn, $sqlThem);
        header("Location: admin.php?page_layout=dongvon&ok=1");
        exit;
    } else {
        $loi = "Vui lòng nhập đầy đủ thông tin và số tiền lớn hơn 0!";
    }
}

if (isset($_GET['ok'])) {
    $thongBao = "Đã lưu thông tin dòng vốn thành công!";
}

// Đọc lại cài đặt vốn ban đầu
$kqCd = mysqli_query($conn, "SELECT von_ban_dau FROM cai_dat WHERE id = 1");
$cd = mysqli_fetch_assoc($kqCd);
$vonBanDau = (int)$cd['von_ban_dau'];

// Tính tổng Thu vốn và tổng Chi bằng vòng lặp while
$tongThuVon = 0;
$tongChiVon = 0;
$kqDv = mysqli_query($conn, "SELECT * FROM dong_von ORDER BY ngay DESC, id DESC");
$dsDongVon = [];
while ($row = mysqli_fetch_assoc($kqDv)) {
    if ($row['loai'] == 'Thu') {
        $tongThuVon += $row['so_tien'];
    } else {
        $tongChiVon += $row['so_tien'];
    }
    $dsDongVon[] = $row;
}

// Cộng tổng doanh thu các đơn đã hoàn thành
$doanhThuBanHang = 0;
$kqDt = mysqli_query($conn, "SELECT tong_tien FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($d = mysqli_fetch_assoc($kqDt)) {
    $doanhThuBanHang += $d['tong_tien'];
}

$soDuHienTai = $vonBanDau + $tongThuVon + $doanhThuBanHang - $tongChiVon;
?>

<div class="ds-thong-ke">
    <div class="o-thong-ke">
        <span>Vốn đầu tư ban đầu</span>
        <b><?php echo number_format($vonBanDau, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Tổng vốn nạp thêm (Thu)</span>
        <b style="color: green;">+<?php echo number_format($tongThuVon, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Doanh thu bán món đã thu</span>
        <b style="color: #0b57d0;">+<?php echo number_format($doanhThuBanHang, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Tổng chi nhập hàng / vận hành</span>
        <b style="color: red;">-<?php echo number_format($tongChiVon, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Quỹ dòng vốn hiện tại</span>
        <b style="color: #b85c00;"><?php echo number_format($soDuHienTai, 0, ',', '.'); ?>đ</b>
    </div>
</div>

<?php if ($loi != "") { ?>
    <p class="loi"><?php echo $loi; ?></p>
<?php } ?>
<?php if ($thongBao != "") { ?>
    <p class="ok"><?php echo $thongBao; ?></p>
<?php } ?>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div class="hop" style="flex: 1; min-width: 260px;">
        <h3>Thiết Lập Vốn Ban Đầu</h3>
        <form action="admin.php?page_layout=dongvon" method="POST">
            <b>Số vốn ban đầu (VNĐ):</b>
            <input type="number" name="vonBanDau" value="<?php echo $vonBanDau; ?>">
            <button type="submit" class="nut">Cập nhật vốn ban đầu</button>
        </form>
    </div>

    <div class="hop" style="flex: 2; min-width: 340px;">
        <h3>Ghi Phiếu Thu / Chi Dòng Vốn</h3>
        <form action="admin.php?page_layout=dongvon" method="POST">
            <div style="display: flex; gap: 12px;">
                <div style="flex: 1;">
                    <b>Loại phiếu:</b>
                    <select name="loai">
                        <option value="Chi">Chi ra (Nhập hàng, mặt bằng, điện nước...)</option>
                        <option value="Thu">Thu vào (Bổ sung thêm vốn...)</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <b>Hạng mục:</b>
                    <input type="text" name="hangMuc" placeholder="VD: Nhập nguyên liệu, Mặt bằng...">
                </div>
            </div>
            <div style="display: flex; gap: 12px;">
                <div style="flex: 1;">
                    <b>Số tiền (VNĐ):</b>
                    <input type="number" name="soTien" placeholder="VD: 1500000">
                </div>
                <div style="flex: 1;">
                    <b>Ngày ghi nhận:</b>
                    <input type="date" name="ngay" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <b>Nội dung chi tiết:</b>
            <input type="text" name="noiDung" placeholder="Nhập nội dung thu/chi...">
            <button type="submit" class="nut nut-xanh">+ Lưu phiếu thu chi</button>
        </form>
    </div>
</div>

<div class="hop">
    <h3>Bảng Lịch Sử Thu / Chi Dòng Vốn</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Ngày</th>
            <th>Loại</th>
            <th>Hạng mục</th>
            <th>Nội dung</th>
            <th>Số tiền</th>
            <th>Chức năng</th>
        </tr>
        <?php for ($i = 0; $i < count($dsDongVon); $i++) { 
            $dv = $dsDongVon[$i];
        ?>
            <tr>
                <td><?php echo $dv['id']; ?></td>
                <td><?php echo $dv['ngay']; ?></td>
                <td>
                    <?php if ($dv['loai'] == 'Thu') { ?>
                        <span class="ok">Thu vốn</span>
                    <?php } else { ?>
                        <span class="loi">Chi phí</span>
                    <?php } ?>
                </td>
                <td><b><?php echo htmlspecialchars($dv['hang_muc']); ?></b></td>
                <td style="text-align: left;"><?php echo htmlspecialchars($dv['noi_dung']); ?></td>
                <td>
                    <b><?php echo ($dv['loai'] == 'Thu' ? '+' : '-') . number_format($dv['so_tien'], 0, ',', '.'); ?>đ</b>
                </td>
                <td>
                    <a class="nut nut-do" href="admin.php?page_layout=xoadongvon&id=<?php echo $dv['id']; ?>" onclick="return confirm('Xóa dòng này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
