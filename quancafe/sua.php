<?php
include 'kiemtra.php';
$id = (int)($_GET['id'] ?? 0);

if (isset($_POST['hoTen'], $_POST['sdt'], $_POST['ngayDen'], $_POST['soNguoi'], $_POST['khuVuc'])) {
    $hoTen = mysqli_real_escape_string($conn, trim($_POST['hoTen']));
    $sdt = mysqli_real_escape_string($conn, trim($_POST['sdt']));
    $ngayDen = mysqli_real_escape_string($conn, $_POST['ngayDen']);
    $soNguoi = (int)$_POST['soNguoi'];
    $khuVuc = mysqli_real_escape_string($conn, $_POST['khuVuc']);
    if ($hoTen != "" && $sdt != "" && $ngayDen != "") {
        mysqli_query($conn, "UPDATE dat_ban SET ho_ten='$hoTen', sdt='$sdt', ngay_den='$ngayDen',
                             so_nguoi=$soNguoi, khu_vuc='$khuVuc' WHERE id=$id");
        header("Location: quanly.php");
        exit;
    }
}
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dat_ban WHERE id=$id"));
if (!$row) die("Không tìm thấy");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<form class="hop" method="POST" action="sua.php?id=<?php echo $id ?>">
    <h2>Sửa đặt bàn</h2>
    <input type="text" name="hoTen" value="<?php echo htmlspecialchars($row['ho_ten']) ?>">
    <input type="text" name="sdt" value="<?php echo htmlspecialchars($row['sdt']) ?>">
    <input type="date" name="ngayDen" value="<?php echo $row['ngay_den'] ?>">
    <select name="soNguoi">
        <?php for ($i = 1; $i <= 6; $i++) { ?>
            <option value="<?php echo $i ?>" <?php if ($i == $row['so_nguoi']) echo 'selected' ?>><?php echo $i ?> người</option>
        <?php } ?>
    </select>
    <label><input type="radio" name="khuVuc" value="Trong nhà" <?php if ($row['khu_vuc'] == 'Trong nhà') echo 'checked' ?>> Trong nhà</label>
    <label><input type="radio" name="khuVuc" value="Sân" <?php if ($row['khu_vuc'] == 'Sân') echo 'checked' ?>> Sân</label>
    <button>Cập nhật</button>
</form>
