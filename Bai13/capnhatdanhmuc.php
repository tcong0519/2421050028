<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CapNhatDanhMuc</title>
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
        $sql = "SELECT * FROM `the_loai` WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $the_loai = mysqli_fetch_assoc($result);
    ?>
    <div class=khoi>
        <div class="noi-dung">
        <h1>Cập nhật the_loai</h1>
        <form action="index.php?page_layout=capnhatdanhmuc&id=<?php echo $id ?>" method="POST">
            <div class="">
                <input type="text" name="tentheloai" value="<?php echo $the_loai['ten_the_loai'] ?>" id="" placeholder="Tên thể loại">
            </div>
            <button class="nut-bam">Cập nhật</button>
        </form>
        <?php
            if(isset($_POST['tentheloai']))
            {
                $tentheloai = $_POST['tentheloai'];
                if(!empty($tentheloai)){
                    $sql_update = "UPDATE `the_loai` SET `ten_the_loai`='$tentheloai' WHERE `id`='$id'";
                    //echo $sql;
                    $result_update = mysqli_query($conn,$sql_update);
                    if($result_update){
                        header("Location: index.php?page_layout=danhmuc");
                    }
                    else{
                        echo "Update danh mục thất bại!";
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