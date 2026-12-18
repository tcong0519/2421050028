<?php
ob_start();
session_start();
if (!isset($_SESSION['dangnhap']) || $_SESSION['dangnhap'] != "thanhcong") {
    header("Location: dangnhap.php");
    exit();
}
include 'connect.php';

// Xử lý XÓA
if (isset($_GET['xoa'])) {
    $id_xoa = $_GET['xoa'];
    mysqli_query($conn, "DELETE FROM dat_ban WHERE id = '$id_xoa'");
    header("Location: quanly.php");
    exit();
}

// Xử lý CẬP NHẬT (Sửa)
if (isset($_POST['btn_capnhat'])) {
    $id = $_POST['id'];
    $ho_ten = $_POST['ho_ten'];
    $sdt = $_POST['sdt'];
    $ngay_den = $_POST['ngay_den'];
    $so_nguoi = $_POST['so_nguoi'];
    $khu_vuc = $_POST['khu_vuc'];

    $sql_update = "UPDATE dat_ban SET ho_ten='$ho_ten', sdt='$sdt', ngay_den='$ngay_den', so_nguoi='$so_nguoi', khu_vuc='$khu_vuc' WHERE id='$id'";
    mysqli_query($conn, $sql_update);
    header("Location: quanly.php");
    exit();
}

// Lấy thông tin dòng đang sửa nếu có
$dong_sua = null;
if (isset($_GET['sua'])) {
    $id_sua = $_GET['sua'];
    $res_sua = mysqli_query($conn, "SELECT * FROM dat_ban WHERE id = '$id_sua'");
    $dong_sua = mysqli_fetch_assoc($res_sua);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Đặt Bàn</title>
    <style>
        body { font-family: Arial; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        tr, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        .nut-them {
            background-color: #282C34;
            color: white; 
            text-decoration: none; 
            padding: 10px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .capnhat {
            background-color: #282C34;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
        }
        .xoa {
            background-color: red;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
        }
        .khung-sua {
            background-color: antiquewhite;
            padding: 15px;
            border: 1px solid black;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <h1>Quản Lý Đặt Bàn</h1>
    <a class="nut-them" href="index.php">Về Trang Chủ</a>
    <a class="nut-them" href="dangxuat.php" style="background-color: #5A3825;">Đăng Xuất</a>

    <?php if ($dong_sua != null) { ?>
        <div class="khung-sua">
            <h3>Cập Nhật Đặt Bàn #<?php echo $dong_sua['id']; ?></h3>
            <form action="quanly.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $dong_sua['id']; ?>">
                Họ tên: <input type="text" name="ho_ten" value="<?php echo $dong_sua['ho_ten']; ?>" required>
                SĐT: <input type="text" name="sdt" value="<?php echo $dong_sua['sdt']; ?>" required>
                Ngày đến: <input type="date" name="ngay_den" value="<?php echo $dong_sua['ngay_den']; ?>" required>
                Số người: <input type="number" name="so_nguoi" min="1" max="6" value="<?php echo $dong_sua['so_nguoi']; ?>" required>
                Khu vực: 
                <select name="khu_vuc">
                    <option value="Trong nhà" <?php if ($dong_sua['khu_vuc'] == 'Trong nhà') echo 'selected'; ?>>Trong nhà</option>
                    <option value="Sân" <?php if ($dong_sua['khu_vuc'] == 'Sân') echo 'selected'; ?>>Sân</option>
                </select>
                <button type="submit" name="btn_capnhat">Cập nhật</button>
                <a href="quanly.php">Hủy</a>
            </form>
        </div>
    <?php } ?>

    <?php
        $sql = "SELECT * FROM dat_ban";
        $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên Người Đặt</th>
            <th>Số Điện Thoại</th>
            <th>Ngày Đến</th>
            <th>Số Người</th>
            <th>Khu Vực</th>
            <th>Chức Năng</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ho_ten']; ?></td>
            <td><?php echo $row['sdt']; ?></td>
            <td><?php echo $row['ngay_den']; ?></td>
            <td><?php echo $row['so_nguoi']; ?></td>
            <td><?php echo $row['khu_vuc']; ?></td>
            <td>
                <a href="quanly.php?sua=<?php echo $row['id']; ?>" class="capnhat">Cập nhật</a>
                <a href="quanly.php?xoa=<?php echo $row['id']; ?>" class="xoa" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
