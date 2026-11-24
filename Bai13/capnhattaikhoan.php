<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CapNhatTaiKhoan</title>
    <style>
    .khoi{
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
            display: flex;
            text-align: center;
        }
    input{
        padding:5px 0;
        margin:10px 0;
        border-radius: 10px;
    }
    form{
        padding: 10px;
    }
    h1{
        text-align: center;
        margin: 5px 2px;
    }
    .nut-bam{
        width: 100%;
        padding: 5px;
        border-radius: 10px;
    }

    </style>
</head>
<body>
    <?php 
        $id = $_GET['id'];
        $sql = "SELECT * FROM `nguoi_dung` WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $nguoidung = mysqli_fetch_assoc($result);
    ?>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Cập nhật tài khoản</h1>
        <form action="index.php?page_layout=capnhattaikhoan&id=<?php echo $id ?>" method="POST">
            <div class="">
                <input type="text" name="tenDangNhap" value="<?php echo $nguoidung['ten_dang_nhap'] ?>" id="" placeholder="Tên đăng nhập">
            </div>
            <div class="">
                <input type="password" name="matKhau" value="<?php echo $nguoidung['mat_khau'] ?>" id="" placeholder="Mật khẩu">
            </div>
            <div class="">
                <input type="email" name="email" value="<?php echo $nguoidung['email'] ?>" id="" placeholder="Email">
            </div>
            <div class="">
                <input type="text" name="hoten" value="<?php echo $nguoidung['ho_ten'] ?>" id="" placeholder="Họ và tên">
            </div>
            <div class="">
                <input type="date" name="ngaysinh" value="<?php echo $nguoidung['ngay_sinh'] ?>" id="" placeholder="Ngày sinh">
            </div>
            <div class="">
                <input type="text" name="sdt" value="<?php echo $nguoidung['sdt'] ?>" id="" placeholder="Số điẹn thoại">
            </div>
            <div class="">
                <input type="radio" name="gioitinh" id="" value="1" value="<?php echo $nguoidung['gioi_tinh']==true?"checked":"" ?>"> Nam
                <input type="radio" name="gioitinh" id="" value="0" value="<?php echo !$nguoidung['gioi_tinh']==false?"checked":"" ?>"> Nữ
            </div>
            <button class="nut-bam">Cập nhật</button>
        </form>
        <?php
            if(isset($_POST['tenDangNhap']) && 
            isset($_POST['matKhau']) && 
            isset($_POST['email']) && 
            isset($_POST['hoten']) &&
            isset($_POST['ngaysinh']) &&
            isset($_POST['sdt']) &&
            isset($_POST['gioitinh']))
            {
                $tenDangNhap = $_POST['tenDangNhap'];
                $matKhau = $_POST['matKhau'];
                $email = $_POST['email'];
                $hoten = $_POST['hoten'];
                $ngaysinh = $_POST['ngaysinh'];
                $sdt = $_POST['sdt'];
                $gioitinh = $_POST['gioitinh'];
                if(!empty($tenDangNhap) && 
                    !empty($matKhau) && 
                    !empty($email) && 
                    !empty($hoten) &&
                    !empty($ngaysinh) &&
                    !empty($sdt)
                    ){
                    //người dùng nhập đủ thông tin
                    // $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`, `sdt`, `gioi_tinh`) 
                    // VALUES ('$tenDangNhap','$matKhau','$email','$hoten','$ngaysinh','$sdt','$gioitinh')";
                    $sql_update = "UPDATE `nguoi_dung` SET `ten_dang_nhap`='$tenDangNhap',`mat_khau`='$matKhau',`email`='$email',
                    `ho_ten`='$hoten',`ngay_sinh`='$ngaysinh',`sdt`='$sdt',`gioi_tinh`='$gioitinh' WHERE `id`='$id'";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql_update);
                    if($result_update){
                        header("Location: index.php?page_layout=taikhoan");
                    }
                    else{
                        echo "Update người dùng thất bại!";
                    }
                }
                else{
                    //người dùng nhập thiếu thông tin
                    echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
                }
            }
            
        ?>
        </div>
    </div>

</body>
</html>