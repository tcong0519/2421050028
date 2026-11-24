<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CapNhatPhim</title>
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
        $sql = "SELECT * FROM `phim` WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $phim = mysqli_fetch_assoc($result);
    ?>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Cập nhật phim</h1>
        <form action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST">
            <div class="">
                <input type="text" name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" id="" placeholder="Tên Phim">
            </div>
            <div class="">
                <input type="text" name="quocGia" value="<?php echo $phim['quoc_gia'] ?>" id="" placeholder="Quốc Gia">
            </div>
            <div class="">
                <input type="date" name="nam" value="<?php echo $phim['nam'] ?>" id="" placeholder="Năm">
            </div>
            <div class="">
                <input type="number" name="doTuoi" value="<?php echo $phim['do_tuoi'] ?>" id="" placeholder="Độ Tuổi">
            </div>
            <div class="">
                <input type="text" name="moTa" value="<?php echo $phim['mo_ta'] ?>" id="" placeholder="Mô Tả">
            </div>
        
            <button class="nut-bam">Cập nhật</button>
        </form>
        <?php
            if(isset($_POST['tenPhim']) && 
            isset($_POST['quocGia']) && 
            isset($_POST['nam']) && 
            isset($_POST['doTuoi']) &&
            isset($_POST['moTa']))
            {
                $tenPhim = $_POST['tenPhim'];
                $quocGia = $_POST['quocGia'];
                $nam = $_POST['nam'];
                $doTuoi = $_POST['doTuoi'];
                $moTa = $_POST['moTa'];
                if(!empty($tenPhim) && 
                    !empty($quocGia) && 
                    !empty($nam) && 
                    !empty($doTuoi) &&
                    !empty($moTa)
                    ){
                    $sql_update = "UPDATE `phim` SET `ten_phim`='$tenPhim',`quoc_gia`='$quocGia',`nam`='$nam',
                    `do_tuoi`='$doTuoi',`mo_ta`='$moTa' WHERE `id`='$id'";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql_update);
                    if($result_update){
                        header("Location: index.php?page_layout=phim");
                    }
                    else{
                        echo "Update phim thất bại!";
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