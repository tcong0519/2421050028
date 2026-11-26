<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemPhim</title>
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
        width: 100%;
        padding:5px 0;
        margin:10px 0;
        border-radius: 10px;
        text-align: center;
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
    div{
        width: 100%;
    }
    h3{
        margin: 0;
    }
    #dao-dien{
        width: 100%;
        padding:5px 0;
        margin:10px 0;
        border-radius: 10px;
    }
    #the-loai{
        width: 100%;
        padding:5px 0;
        margin:10px 0;
        border-radius: 10px;
    }
    </style>
</head>
<body>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Thêm phim</h1>
        <form action="index.php?page_layout=themphim" method="POST" enctype="multipart/form-data">
            <div class="">
                <input type="text" name="tenPhim"  id="" placeholder="Tên Phim">
            </div>
            <div class="">
                <input type="text" name="quocGia"  id="" placeholder="Quốc Gia">
            </div>
            <?php 
                $sqlDaoDien = "SELECT * FROM dao_dien";
                $resultDaoDien = mysqli_query($conn,$sqlDaoDien);
            ?>
            <div class="">
                <select name="daoDienId" id="dao-dien"> 
                    <?php 
                        while($row = mysqli_fetch_array($resultDaoDien))
                        {
                    ?>
                        <option value="<?php echo $row['id'] ?>"><?php echo $row['ho_ten'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </div>
            <?php 
                $sqlTheLoai = "SELECT * FROM the_loai";
                $resultTheLoai = mysqli_query($conn,$sqlTheLoai);
            ?>
            <div class="">
                <select name="tenTheLoai" id="the-loai">
                    <?php 
                        while($row = mysqli_fetch_array($resultTheLoai))
                        {
                    ?>
                        <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </div>
            <div class="">
                <input type="date" name="nam" id="" placeholder="Năm">
            </div>
            <div class="">
                <input type="number" name="doTuoi" id="" placeholder="Độ Tuổi">
            </div>
            <div class="">
                <input type="text" name="moTa" id="" placeholder="Mô Tả">
            </div>
            <!-- <div>
                <input type="url" name="trailer" placeholder="Link URL Trailer">
            </div>
            <div>
                 <h3>Chọn Poster</h3>
                <input type="file" name ="poster" placeholder="Poster">
            </div> -->
            <button class="nut-bam" type="submit">Thêm</button>
        </form>
        <?php
            if(isset($_POST['tenPhim']) && 
            isset($_POST['quocGia']) && 
            isset($_POST['daoDienId']) &&
            isset($_POST['nam']) && 
            isset($_POST['doTuoi']) &&
            isset($_POST['moTa']))
            {
                $tenPhim = $_POST['tenPhim'];
                $quocGia = $_POST['quocGia'];
                $tenTheLoai = $_POST['tenTheLoai'];
                $dao_dien_id = $_POST['daoDienId'];
                $nam = $_POST['nam'];
                $doTuoi = $_POST['doTuoi'];
                $moTa = $_POST['moTa'];
                // $trailer = $_POST['trailer'];
                // $poster = $_POST['poster'];
                if(!empty($tenPhim) && 
                    !empty($quocGia) && 
                    !empty($_POST['daoDienId']) &&
                    !empty($nam) && 
                    !empty($doTuoi) &&
                    !empty($moTa)
                    ){
                    $sqlThem = "INSERT INTO `phim`(`ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`)
                    VALUES ('$tenPhim','$quocGia','$dao_dien_id','$nam','$doTuoi','$moTa')";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sqlThem);
                    if($result_update){
                        $phimIdMoi = mysqli_insert_id($conn);
                        $sqlThemTheLoai = "INSERT INTO `phim_the_loai`(`phim_id`, `the_loai_id`) VALUES ('$phimIdMoi', '$tenTheLoai')";
                        mysqli_query($conn, $sqlThemTheLoai);
                        header("Location: index.php?page_layout=phim");
                    }
                    else{
                        echo "Thêm phim thất bại!";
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