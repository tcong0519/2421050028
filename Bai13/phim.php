<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phim</title>
    <style>
        table{
            /* width: 100%; */
            margin-top: 20px;
        }
        tr ,th ,td{
            border: 1px solid black;
        }
        .nut-them {
            background-color: #282C34;
            color: white; 
            text-decoration: none; 
            padding: 10px;
            margin-bottom: 20px;
        }
        .capnhat{
            background-color: #282C34;

        }
        .xoa{
            background-color:   red;
        }
    </style>
</head>
<body>
    <h1>Phim</h1>
    <a class="nut-them" href="index.php?page_layout=themphim">Thêm phim</a>
    <?php
    $sql = "SELECT p.*, dd.ho_ten, tl.ten_the_loai 
                FROM phim p
                LEFT JOIN dao_dien dd ON p.dao_dien_id = dd.id
                LEFT JOIN phim_the_loai ptl ON p.id = ptl.phim_id
                LEFT JOIN the_loai tl ON tl.id = ptl.the_loai_id";
        $result = mysqli_query($conn, $sql);
    ?>


    <table>
        <tr>
            <th>ID</th>
            <th>Tên Phim</th>
            <th>Quốc Gia</th>
            <th>Đạo diễn</th>
            <th>Năm</th>
            <th>Độ Tuổi</th>
            <th>Thể loại</th>
            <th>Mô Tả</th>
            <th>Trailer</th>
            <th>Poster</th>
            <th>Chức năng</th>
        </tr>
        <?php 
            while($row = mysqli_fetch_assoc($result))
            {

        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['quoc_gia'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['nam'] ?></td>
            <td><?php echo $row['do_tuoi'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td><?php echo $row['mo_ta'] ?></td>
            <td><?php echo $row['trailer'] ?></td>
            <td>
                <img src="<?php echo $row['poster'] ?>" width="80">
            </td>
            <td>
                <a href="index.php?page_layout=capnhatphim&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
                <a href="index.php?page_layout=xoaphim&id=<?php echo $row['id'] ?>" class="xoa">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>