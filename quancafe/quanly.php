<?php
// Câu 14: danh sách đặt bàn
include 'kiemtra.php';
$result = mysqli_query($conn, "SELECT * FROM dat_ban ORDER BY ngay_den");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<div class="trang">
    <h2>Danh sách đặt bàn</h2>
    <a href="dangxuat.php">Đăng xuất</a>
    <table>
        <tr><th>ID</th><th>Họ tên</th><th>SĐT</th><th>Ngày đến</th><th>Số người</th><th>Khu vực</th><th>Chức năng</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo htmlspecialchars($row['ho_ten']) ?></td>
            <td><?php echo htmlspecialchars($row['sdt']) ?></td>
            <td><?php echo $row['ngay_den'] ?></td>
            <td><?php echo $row['so_nguoi'] ?></td>
            <td><?php echo htmlspecialchars($row['khu_vuc']) ?></td>
            <td>
                <a href="sua.php?id=<?php echo $row['id'] ?>">Sửa</a> |
                <a href="xoa.php?id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
