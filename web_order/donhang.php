<?php
// Duyệt đơn sang Đã hoàn thành (cộng vào doanh thu)
if (isset($_GET['hoanthanh'])) {
    $idDon = (int)$_GET['hoanthanh'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hoàn thành' WHERE id = $idDon");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

// Hủy đơn
if (isset($_GET['huy'])) {
    $idDon = (int)$_GET['huy'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $idDon");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

$loc = isset($_GET['trang_thai']) ? trim($_GET['trang_thai']) : "";
$sql = "SELECT * FROM don_hang";
if ($loc != "") {
    $locSql = mysqli_real_escape_string($conn, $loc);
    $sql .= " WHERE trang_thai = '$locSql'";
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="hop">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h2 style="margin: 0;">Danh Sách Đơn Khách Đặt</h2>
        <div>
            <a class="nut <?php echo ($loc == '') ? '' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang">Tất cả</a>
            <a class="nut <?php echo ($loc == 'Chờ xác nhận') ? 'nut-cam' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&trang_thai=Chờ xác nhận">Chờ xác nhận</a>
            <a class="nut <?php echo ($loc == 'Đã hoàn thành') ? 'nut-xanh' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&trang_thai=Đã hoàn thành">Đã hoàn thành</a>
            <a class="nut <?php echo ($loc == 'Đã hủy') ? 'nut-do' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&trang_thai=Đã hủy">Đã hủy</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Ngày đặt</th>
            <th>Khách hàng</th>
            <th>Hình thức & Nơi nhận</th>
            <th>Các món khách chọn</th>
            <th>Tổng vốn</th>
            <th>Tổng thu</th>
            <th>Lãi đơn</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="10">Chưa có đơn hàng nào.</td></tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { 
            $donId = $row['id'];
            $dsCt = mysqli_query($conn, "SELECT * FROM chi_tiet_don_hang WHERE don_hang_id = $donId");
            $laiDon = $row['tong_tien'] - $row['tong_gia_von'];
        ?>
            <tr>
                <td><b>#<?php echo $row['id']; ?></b></td>
                <td><?php echo $row['ngay_dat']; ?></td>
                <td>
                    <b><?php echo htmlspecialchars($row['ho_ten']); ?></b><br>
                    <?php echo htmlspecialchars($row['sdt']); ?>
                </td>
                <td>
                    <b><?php echo htmlspecialchars($row['hinh_thuc']); ?></b><br>
                    <?php echo htmlspecialchars($row['ban_dia_chi']); ?>
                    <?php if (!empty($row['ghi_chu'])) { ?>
                        <br><small style="color: #b85c00;">Ghi chú: <?php echo htmlspecialchars($row['ghi_chu']); ?></small>
                    <?php } ?>
                </td>
                <td style="text-align: left;">
                    <?php while ($ct = mysqli_fetch_assoc($dsCt)) { ?>
                        <div>- <?php echo htmlspecialchars($ct['ten_mon']); ?> <b>x<?php echo $ct['so_luong']; ?></b> (<?php echo number_format($ct['thanh_tien'], 0, ',', '.'); ?>đ)</div>
                    <?php } ?>
                </td>
                <td><?php echo number_format($row['tong_gia_von'], 0, ',', '.'); ?>đ</td>
                <td><b><?php echo number_format($row['tong_tien'], 0, ',', '.'); ?>đ</b></td>
                <td style="color: green; font-weight: bold;">+<?php echo number_format($laiDon, 0, ',', '.'); ?>đ</td>
                <td>
                    <?php if ($row['trang_thai'] == 'Đã hoàn thành') { ?>
                        <span class="ok">Đã hoàn thành</span>
                    <?php } elseif ($row['trang_thai'] == 'Đã hủy') { ?>
                        <span class="loi">Đã hủy</span>
                    <?php } else { ?>
                        <b style="color: #e67e22;">Chờ xác nhận</b>
                    <?php } ?>
                </td>
                <td>
                    <?php if ($row['trang_thai'] == 'Chờ xác nhận') { ?>
                        <a class="nut nut-xanh" href="admin.php?page_layout=donhang&hoanthanh=<?php echo $row['id']; ?>">Hoàn thành</a>
                        <a class="nut nut-cam" href="admin.php?page_layout=donhang&huy=<?php echo $row['id']; ?>">Hủy</a>
                    <?php } ?>
                    <a class="nut nut-do" href="admin.php?page_layout=xoadonhang&id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa đơn hàng này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
