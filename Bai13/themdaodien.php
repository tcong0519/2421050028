<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemDaoDien</title>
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
        <h1>Thêm Đạo Diễn</h1>
        <form action="index.php?page_layout=themdaodien" method="POST">
            <div class="">
                <input type="text" name="tenDaoDien"  id="" placeholder="Tên Đạo Diễn">
            </div>
            <div class="">
                <input type="date" name="ngaySinh"  id="" placeholder="Ngày Sinh">
            </div>
            <button class="nut-bam">Thêm</button>
        </form>
        <?php
            if(isset($_POST['tenDaoDien']) && isset($_POST['ngaySinh']))
            {
                $tenDaoDien = $_POST['tenDaoDien'];
                $ngaySinh = $_POST['ngaySinh'];
                if(!empty($tenDaoDien) && !empty($_POST['ngaySinh'])){
                    $sql = "INSERT INTO `dao_dien`(`ho_ten`,`ngay_sinh`) VALUES ('$tenDaoDien','$ngaySinh')";
                    //echo $sql;
                    $result = mysqli_query($conn,$sql);
                    if($result){
                        header("Location: index.php?page_layout=daodien");
                    }
                    else{
                        echo "Thêm đạo diễn thất bại!";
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