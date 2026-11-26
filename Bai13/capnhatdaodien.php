<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CapNhatDaoDien</title>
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
        $sql = "SELECT * FROM `dao_dien` WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $dao_dien = mysqli_fetch_assoc($result);
    ?>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Cập nhật đạo diễn</h1>
        <form action="index.php?page_layout=capnhatdaodien&id=<?php echo $id ?>" method="POST">
            <div class="">
                <input type="text" name="tenDaoDien" value="<?php echo $dao_dien['ho_ten'] ?>" id="" placeholder="Tên Đạo Diễn">
            </div>
            <div class="">
                <input type="date" name="ngaySinh" value="<?php echo $dao_dien['ngay_sinh'] ?>" id="" placeholder="Ngày Sinh">
            </div>
            <button class="nut-bam">Cập nhật</button>
        </form>
        <?php
            if(isset($_POST['tenDaoDien']) && isset($_POST['ngaySinh']))
            {
                $tenDaoDien = $_POST['tenDaoDien'];
                $ngaySinh = $_POST['ngaySinh'];
                if(!empty($tenDaoDien) && !empty($_POST['ngaySinh'])){
                    $sql_update = "UPDATE `dao_dien` SET `ho_ten`='$tenDaoDien',`ngay_sinh` = '$ngaySinh' WHERE `id`='$id'";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql_update);
                    if($result_update){
                        header("Location: index.php?page_layout=daodien");
                    }
                    else{
                        echo "Update đạo diễn thất bại!";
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