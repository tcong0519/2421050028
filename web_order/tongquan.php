<?php
$tuNgay = isset($_GET['tu_ngay']) ? trim($_GET['tu_ngay']) : "";
$denNgay = isset($_GET['den_ngay']) ? trim($_GET['den_ngay']) : "";

$sqlDon = "SELECT * FROM don_hang WHERE 1 = 1";
if ($tuNgay != "") {
    $tuSql = mysqli_real_escape_string($conn, $tuNgay);
    $sqlDon .= " AND ngay_dat >= '$tuSql'";
}
if ($denNgay != "") {
    $denSql = mysqli_real_escape_string($conn, $denNgay);
    $sqlDon .= " AND ngay_dat <= '$denSql'";
}

// Tính tổng doanh thu, giá vốn và số đơn bằng vòng lặp cơ bản
$tongDoanhThu = 0;
$tongGiaVonMon = 0;
$soDonHoanThanh = 0;
$soDonCho = 0;

$kqDon = mysqli_query($conn, $sqlDon);
while ($d = mysqli_fetch_assoc($kqDon)) {
    if ($d['trang_thai'] == 'Đã hoàn thành') {
        $tongDoanhThu += $d['tong_tien'];
        $tongGiaVonMon += $d['tong_gia_von'];
        $soDonHoanThanh++;
    }
    if ($d['trang_thai'] == 'Chờ xác nhận') {
        $soDonCho++;
    }
}
$loiNhuanBanMon = $tongDoanhThu - $tongGiaVonMon;

// Tính quỹ dòng vốn hiện tại của quán
$vonBanDau = (int)$caiDat['von_ban_dau'];
$tongThu = 0;
$tongChi = 0;
$kqDv = mysqli_query($conn, "SELECT * FROM dong_von");
while ($dv = mysqli_fetch_assoc($kqDv)) {
    if ($dv['loai'] == 'Thu') {
        $tongThu += $dv['so_tien'];
    } else {
        $tongChi += $dv['so_tien'];
    }
}

$doanhThuTatCa = 0;
$kqAll = mysqli_query($conn, "SELECT tong_tien FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($r = mysqli_fetch_assoc($kqAll)) {
    $doanhThuTatCa += $r['tong_tien'];
}
$quyVonHienTai = $vonBanDau + $tongThu + $doanhThuTatCa - $tongChi;

// Thống kê số lượng bán & doanh thu theo từng món
$dkNgayCt = "";
if ($tuNgay != "") {
    $dkNgayCt .= " AND dh.ngay_dat >= '" . mysqli_real_escape_string($conn, $tuNgay) . "'";
}
if ($denNgay != "") {
    $dkNgayCt .= " AND dh.ngay_dat <= '" . mysqli_real_escape_string($conn, $denNgay) . "'";
}

$sqlThongKeMon = "SELECT ct.* FROM chi_tiet_don_hang ct
                  LEFT JOIN don_hang dh ON ct.don_hang_id = dh.id
                  WHERE dh.trang_thai = 'Đã hoàn thành' $dkNgayCt";
$kqCt = mysqli_query($conn, $sqlThongKeMon);

// Gom nhóm doanh thu từng món bằng mảng PHP đơn giản
$thongKeMon = [];
while ($ct = mysqli_fetch_assoc($kqCt)) {
    $ten = $ct['ten_mon'];
    if (!isset($thongKeMon[$ten])) {
        $thongKeMon[$ten] = [
            'ten_mon' => $ten,
            'so_luong' => 0,
            'tien_von' => 0,
            'doanh_thu' => 0
        ];
    }
    $thongKeMon[$ten]['so_luong'] += $ct['so_luong'];
    $thongKeMon[$ten]['tien_von'] += $ct['gia_von'] * $ct['so_luong'];
    $thongKeMon[$ten]['doanh_thu'] += $ct['thanh_tien'];
}
?>

<?php if ($soDonCho > 0) { ?>
    <div class="hop" style="background-color: #fff8e6; border-color: #f0c36d;">
        Đang có <b><?php echo $soDonCho; ?></b> đơn đặt món mới chờ xác nhận!
        <a class="nut nut-cam" href="admin.php?page_layout=donhang&trang_thai=Chờ xác nhận" style="margin-left: 10px;">Xem & Duyệt ngay</a>
    </div>
<?php } ?>

<div class="ds-thong-ke">
    <div class="o-thong-ke">
        <span>Tổng doanh thu bán hàng</span>
        <b style="color: green;"><?php echo number_format($tongDoanhThu, 0, ',', '.'); ?>đ</b>
        <small><?php echo $soDonHoanThanh; ?> đơn đã hoàn thành</small>
    </div>
    <div class="o-thong-ke">
        <span>Tổng giá vốn món đã bán</span>
        <b><?php echo number_format($tongGiaVonMon, 0, ',', '.'); ?>đ</b>
        <small>Tiền vốn nguyên liệu</small>
    </div>
    <div class="o-thong-ke">
        <span>Lợi nhuận gộp bán món</span>
        <b style="color: #0b57d0;"><?php echo number_format($loiNhuanBanMon, 0, ',', '.'); ?>đ</b>
        <small>Doanh thu trừ giá vốn món</small>
    </div>
    <div class="o-thong-ke">
        <span>Quỹ dòng vốn hiện tại</span>
        <b style="color: #b85c00;"><?php echo number_format($quyVonHienTai, 0, ',', '.'); ?>đ</b>
        <small>Vốn đầu + Thu + Doanh thu - Chi</small>
    </div>
</div>

<div class="hop">
    <h2>Lọc Doanh Thu Theo Khoảng Ngày</h2>
    <form action="admin.php" method="GET" style="display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap;">
        <input type="hidden" name="page_layout" value="tongquan">
        <div>
            <b>Từ ngày:</b>
            <input type="date" name="tu_ngay" value="<?php echo htmlspecialchars($tuNgay); ?>" style="margin-bottom: 0;">
        </div>
        <div>
            <b>Đến ngày:</b>
            <input type="date" name="den_ngay" value="<?php echo htmlspecialchars($denNgay); ?>" style="margin-bottom: 0;">
        </div>
        <div>
            <button type="submit" class="nut">Xem thống kê</button>
            <a class="nut nut-xam" href="admin.php?page_layout=tongquan">Xem tất cả</a>
        </div>
    </form>

    <h3 style="margin-top: 24px;">Bảng Doanh Thu & Lợi Nhuận Theo Từng Món</h3>
    <table>
        <tr>
            <th>Tên món</th>
            <th>Số lượng đã bán</th>
            <th>Tổng giá vốn</th>
            <th>Tổng doanh thu</th>
            <th>Tiền lãi</th>
        </tr>
        <?php if (count($thongKeMon) == 0) { ?>
            <tr><td colspan="5">Chưa có món nào hoàn thành trong khoảng thời gian này.</td></tr>
        <?php } ?>
        <?php foreach ($thongKeMon as $item) { 
            $lai = $item['doanh_thu'] - $item['tien_von'];
        ?>
            <tr>
                <td><b><?php echo htmlspecialchars($item['ten_mon']); ?></b></td>
                <td><?php echo $item['so_luong']; ?> phần</td>
                <td><?php echo number_format($item['tien_von'], 0, ',', '.'); ?>đ</td>
                <td><b><?php echo number_format($item['doanh_thu'], 0, ',', '.'); ?>đ</b></td>
                <td style="color: green; font-weight: bold;">+<?php echo number_format($lai, 0, ',', '.'); ?>đ</td>
            </tr>
        <?php } ?>
    </table>
</div>
