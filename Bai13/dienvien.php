<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DienVien</title>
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
    <h1>Diễn Viên</h1>
    <a class="nut-them" href="index.php?page_layout=themdienvien">Thêm Diễn Viên</a>
    <?php
        $sql = "SELECT * from dien_vien";
        $result = mysqli_query($conn,$sql);

    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên Diễn Viên</th>
            <th>Ngày Sinh</th>
            <th>Chức năng</th>
        </tr>
        <?php 
            while($row = mysqli_fetch_assoc($result))
            {

        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['ngay_sinh'] ?></td>
            <td>
                <a href="index.php?page_layout=capnhatdienvien&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
                <a href="index.php?page_layout=xoadienvien&id=<?php echo $row['id'] ?>" class="xoa">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>