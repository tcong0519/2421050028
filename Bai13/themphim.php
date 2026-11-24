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
    <div class=khoi>
        <div class="noi-dung">
        <h1>Thêm phim</h1>
        <form action="index.php?page_layout=themphim" method="POST">
            <div class="">
                <input type="text" name="tenPhim"  id="" placeholder="Tên Phim">
            </div>
            <div class="">
                <input type="text" name="quocGia"  id="" placeholder="Quốc Gia">
            </div>
            <div class="">
                <input type="number" name="daoDienId"  id="" placeholder="Đạo Diễn ID">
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
        
            <button class="nut-bam">Thêm</button>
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
                $dao_dien_id = $_POST['daoDienId'];
                $nam = $_POST['nam'];
                $doTuoi = $_POST['doTuoi'];
                $moTa = $_POST['moTa'];
                if(!empty($tenPhim) && 
                    !empty($quocGia) && 
                    !empty($_POST['daoDienId']) &&
                    !empty($nam) && 
                    !empty($doTuoi) &&
                    !empty($moTa)
                    ){
                    $sql = "INSERT INTO `phim`(`ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`)
                    VALUES ('$tenPhim','$quocGia','$dao_dien_id','$nam','$doTuoi','$moTa')";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql);
                    if($result_update){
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