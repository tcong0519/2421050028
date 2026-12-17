<?php
$id = (int)$_GET['id'];
$kqSp = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id");
$sp = mysqli_fetch_assoc($kqSp);

$loi = "";
if (isset($_POST['tenMon']) && isset($_POST['danhMucId']) && isset($_POST['giaVon']) && isset($_POST['giaBan'])) {
    $tenMon = mysqli_real_escape_string($conn, trim($_POST['tenMon']));
    $danhMucId = (int)$_POST['danhMucId'];
    $moTa = mysqli_real_escape_string($conn, trim($_POST['moTa']));
    $giaVon = (int)$_POST['giaVon'];
    $giaBan = (int)$_POST['giaBan'];
    $target_file = $sp['hinh_anh'];

    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["name"] != "") {
        $target_dir = "upload/";
        $fileName = time() . "_" . basename($_FILES["fileToUpload"]["name"]);
        $duongDan = $target_dir . $fileName;
        $imageFileType = strtolower(pathinfo($duongDan, PATHINFO_EXTENSION));

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "webp") {
            $loi = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG, GIF, WEBP!";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $duongDan)) {
                $target_file = $duongDan;
            }
        }
    }

    if ($loi == "") {
        if ($tenMon != "" && $danhMucId > 0 && $giaBan > 0) {
            $anhSql = mysqli_real_escape_string($conn, $target_file);
            $sqlUpdate = "UPDATE san_pham 
                          SET ten_mon = '$tenMon', danh_muc_id = $danhMucId, mo_ta = '$moTa', gia_von = $giaVon, gia_ban = $giaBan, hinh_anh = '$anhSql'
                          WHERE id = $id";
            if (mysqli_query($conn, $sqlUpdate)) {
                header("Location: admin.php?page_layout=sanpham");
                exit;
            } else {
                $loi = "Cập nhật thất bại!";
            }
        } else {
            $loi = "Vui lòng nhập đầy đủ Tên món và Giá bán!";
        }
    }
}

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc");
?>
<div class="hop" style="width: 480px; margin: 20px auto;">
    <h2>Cập Nhật Món</h2>
    <form action="admin.php?page_layout=capnhatsanpham&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <b>Tên món:</b>
        <input type="text" name="tenMon" value="<?php echo htmlspecialchars($sp['ten_mon']); ?>">

        <b>Danh mục:</b>
        <select name="danhMucId">
            <?php while ($dm = mysqli_fetch_array($dsDm)) { ?>
                <option value="<?php echo $dm['id']; ?>" <?php if ($dm['id'] == $sp['danh_muc_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($dm['ten_danh_muc']); ?>
                </option>
            <?php } ?>
        </select>

        <b>Mô tả ngắn:</b>
        <input type="text" name="moTa" value="<?php echo htmlspecialchars($sp['mo_ta']); ?>">

        <b>Giá vốn nguyên liệu (VNĐ):</b>
        <input type="number" name="giaVon" value="<?php echo $sp['gia_von']; ?>">

        <b>Giá bán cho khách (VNĐ):</b>
        <input type="number" name="giaBan" value="<?php echo $sp['gia_ban']; ?>">

        <?php if (!empty($sp['hinh_anh'])) { ?>
            <p>Ảnh hiện tại:<br><img src="<?php echo htmlspecialchars($sp['hinh_anh']); ?>" width="100" style="border-radius: 6px; margin-top: 4px;"></p>
        <?php } ?>

        <b>Đổi ảnh mới (bỏ trống nếu giữ ảnh cũ):</b>
        <input type="file" name="fileToUpload">

        <button type="submit" class="nut nut-xanh">Lưu cập nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
    </form>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
</div>
