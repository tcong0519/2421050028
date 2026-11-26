<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CapNhatDienVien</title>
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
        $sql = "SELECT * FROM `dien_vien` WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $dien_vien = mysqli_fetch_assoc($result);
    ?>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Cập nhật diễn viên</h1>
        <form action="index.php?page_layout=capnhatdienvien&id=<?php echo $id ?>" method="POST">
            <div class="">
                <input type="text" name="tenDienVien" value="<?php echo $dien_vien['ho_ten'] ?>" id="" placeholder="Tên diễn viên">
            </div>
            <div class="">
                <input type="date" name="ngaySinh" value="<?php echo $dien_vien['ngay_sinh'] ?>" id="" placeholder="Ngày Sinh">
            </div>
            <button class="nut-bam">Cập nhật</button>
        </form>
        <?php
            if(isset($_POST['tenDienVien']) && isset($_POST['ngaySinh']))
            {
                $tenDienVien = $_POST['tenDienVien'];
                $ngaySinh = $_POST['ngaySinh'];
                if(!empty($tenDienVien) && !empty($_POST['ngaySinh'])){
                    $sql_update = "UPDATE `dien_vien` SET `ho_ten`='$tenDienVien',`ngay_sinh` = '$ngaySinh' WHERE `id`='$id'";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql_update);
                    if($result_update){
                        header("Location: index.php?page_layout=dienvien");
                    }
                    else{
                        echo "Update diễn viên thất bại!";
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