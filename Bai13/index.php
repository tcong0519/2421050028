 <?php
        ob_start();
        session_start();
        if(!isset($_SESSION['dangnhap']) && $_SESSION['dangnhap'] =="thanhcong"){
            header("Location: dangnhap.php");
        }
        include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiaoDien</title>
    <style>
        /* body{
            margin: 0;
            padding: 0;
        } */
        ul{
            list-style: none;
            display: flex;
            justify-content: space-around;
            gap: 10px;
            background-color: #282C34;
            padding: 15px;
        }
        a{
            text-decoration: none;
            color: white;
        }


    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php?page_layout=trangchu">Trang chủ</a></li>
                <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
                <li><a href="index.php?page_layout=danhmuc">Danh mục</a></li>
                <li><a href="index.php?page_layout=phim">Phim</a></li>
                <li><a href="index.php?page_layout=daodien">Đạo Diễn</a></li>
                <li><a href="index.php?page_layout=dienvien">Diễn Viên</a></li>
            </ul>
        </nav>
    </header>
    <?php
        if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;
                case 'taikhoan':
                    include 'taikhoan.php';
                    break;
                case 'danhmuc':
                    include 'danhmuc.php';
                    break;
                case 'phim':
                    include 'phim.php';
                    break;
                case 'themtaikhoan':
                    include 'themtaikhoan.php';
                    break;
                case 'capnhattaikhoan':
                    include 'capnhattaikhoan.php';
                    break;
                case 'xoataikhoan':
                    include 'xoataikhoan.php';
                    break;
                case 'themphim':
                    include 'themphim.php';
                    break;
                case 'capnhatphim':
                    include 'capnhatphim.php';
                    break;
                case 'xoaphim':
                    include 'xoaphim.php';
                    break;
                case 'themdanhmuc':
                    include 'themdanhmuc.php';
                    break;
                case 'capnhatdanhmuc':
                    include 'capnhatdanhmuc.php';
                    break;
                case 'xoadanhmuc':
                    include 'xoadanhmuc.php';
                    break;
                case 'daodien':
                    include 'daodien.php';
                    break;
                case 'themdaodien':
                    include 'themdaodien.php';
                    break;
                case 'capnhatdaodien':
                    include 'capnhatdaodien.php';
                    break;
                case 'xoadaodien':
                    include 'xoadaodien.php';
                    break;
                case 'dienvien':
                    include 'dienvien.php';
                    break;
                case 'themdienvien':
                    include 'themdienvien.php';
                    break;
                case 'capnhatdienvien':
                    include 'capnhatdienvien.php';
                    break;
                case 'xoadienvien':
                    include 'xoadienvien.php';
                    break;
                default:
                    include 'trangchu.php';
                    break;
                
            }
        }
    ?>
</body>
</html>