<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemTaiKhoan</title>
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
    <div class=khoi>
        <div class="noi-dung">
        <h1>Thêm tài khoản</h1>
        <form action="index.php?page_layout=themtaikhoan" method="POST">
            <div class="">
                <input type="text" name="tenDangNhap" id="" placeholder="Tên đăng nhập">
            </div>
            <div class="">
                <input type="password" name="matKhau" id="" placeholder="Mật khẩu">
            </div>
            <div class="">
                <input type="email" name="email" id="" placeholder="Email">
            </div>
            <div class="">
                <input type="text" name="hoten" id="" placeholder="Họ và tên">
            </div>
            <div class="">
                <input type="date" name="ngaysinh" id="" placeholder="Ngày sinh">
            </div>
            <div class="">
                <input type="text" name="sdt" id="" placeholder="Số điẹn thoại">
            </div>
            <div class="">
                <input type="radio" name="gioitinh" id="" value="1"> Nam
                <input type="radio" name="gioitinh" id="" value="0"> Nữ
            </div>
            <button class="nut-bam">Thêm</button>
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
                    $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`, `sdt`, `gioi_tinh`) 
                    VALUES ('$tenDangNhap','$matKhau','$email','$hoten','$ngaysinh','$sdt','$gioitinh')";
                    //echo $sql;
                    $result = mysqli_query($conn,$sql);
                    if($result){
                        header("Location: index.php?page_layout=taikhoan");
                    }
                    else{
                        echo "Thêm người dùng thất bại!";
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