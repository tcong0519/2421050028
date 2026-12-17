<?php
$loi = "";
if (isset($_POST['tenMon']) && isset($_POST['danhMucId']) && isset($_POST['giaVon']) && isset($_POST['giaBan'])) {
    $tenMon = mysqli_real_escape_string($conn, trim($_POST['tenMon']));
    $danhMucId = (int)$_POST['danhMucId'];
    $moTa = mysqli_real_escape_string($conn, trim($_POST['moTa']));
    $giaVon = (int)$_POST['giaVon'];
    $giaBan = (int)$_POST['giaBan'];
    $target_file = "";

    // Xử lý upload ảnh vào thư mục upload/ (giống Bai13/themphim.php)
    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["name"] != "") {
        $target_dir = "upload/";
        $fileName = time() . "_" . basename($_FILES["fileToUpload"]["name"]);
        $duongDan = $target_dir . $fileName;
        $imageFileType = strtolower(pathinfo($duongDan, PATHINFO_EXTENSION));

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "webp") {
            $loi = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG, GIF, WEBP!";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $duongDan)) {
                $target_file = mysqli_real_escape_string($conn, $duongDan);
            }
        }
    }

    if ($loi == "") {
        if ($tenMon != "" && $danhMucId > 0 && $giaBan > 0) {
            $sql = "INSERT INTO san_pham (danh_muc_id, ten_mon, mo_ta, gia_von, gia_ban, hinh_anh)
                    VALUES ($danhMucId, '$tenMon', '$moTa', $giaVon, $giaBan, '$target_file')";
            if (mysqli_query($conn, $sql)) {
                header("Location: admin.php?page_layout=sanpham");
                exit;
            } else {
                $loi = "Thêm sản phẩm thất bại!";
            }
        } else {
            $loi = "Vui lòng nhập đầy đủ Tên món, Danh mục và Giá bán!";
        }
    }
}

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc");
?>
<div class="hop" style="width: 480px; margin: 20px auto;">
    <h2>Thêm Món Mới</h2>
    <form action="admin.php?page_layout=themsanpham" method="POST" enctype="multipart/form-data">
        <b>Tên món:</b>
        <input type="text" name="tenMon" placeholder="VD: Cà phê muối, Phở bò tái...">

        <b>Danh mục:</b>
        <select name="danhMucId">
            <?php while ($dm = mysqli_fetch_array($dsDm)) { ?>
                <option value="<?php echo $dm['id']; ?>"><?php echo htmlspecialchars($dm['ten_danh_muc']); ?></option>
            <?php } ?>
        </select>

        <b>Mô tả ngắn:</b>
        <input type="text" name="moTa" placeholder="Mô tả hương vị hoặc thành phần...">

        <b>Giá vốn nguyên liệu (VNĐ):</b>
        <input type="number" name="giaVon" value="10000">

        <b>Giá bán cho khách (VNĐ):</b>
        <input type="number" name="giaBan" value="30000">

        <b>Hình ảnh món (tùy chọn):</b>
        <input type="file" name="fileToUpload">

        <button type="submit" class="nut nut-xanh">Thêm món</button>
        <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
    </form>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
</div>
