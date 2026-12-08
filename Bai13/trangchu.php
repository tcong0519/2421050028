<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'connect.php';


// Đổi link YouTube thành link nhúng
if (!function_exists('youtubeEmbed')) {
    function youtubeEmbed($url) {
        $re = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{11})~';
        return preg_match($re, (string)$url, $m)
            ? "https://youtube.com{$m[1]}?autoplay=1&rel=0"
            : '';
    }
}

// Hàm chuẩn hóa đường dẫn ảnh Poster
function getPosterPath($poster) {
    if (empty($poster)) return '';
    if (strpos($poster, 'http') === 0 || strpos($poster, 'upload/') === 0 || strpos($poster, '../') === 0) {
        return $poster;
    }
    return 'upload/' . $poster;
}

$thongBao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_them_phim'])) {
    $tenPhim   = mysqli_real_escape_string($conn, $_POST['tenPhim'] ?? '');
    $quocGia   = mysqli_real_escape_string($conn, $_POST['quocGia'] ?? '');
    $theLoaiId = (int)($_POST['theLoai'] ?? 0);
    $daoDienId = (int)($_POST['daoDien'] ?? 0);
    $nam       = mysqli_real_escape_string($conn, $_POST['nam'] ?? '');
    $doTuoi    = (int)($_POST['doTuoi'] ?? 0);
    $moTa      = mysqli_real_escape_string($conn, $_POST['moTa'] ?? '');
    $trailer   = mysqli_real_escape_string($conn, $_POST['trailer'] ?? '');

    $posterPath = '';
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
        $target_dir = "upload/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $fileName;
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $posterPath = $target_file;
        }
    }

    if (!empty($tenPhim) && !empty($quocGia) && $theLoaiId > 0 && $daoDienId > 0 && !empty($nam) && !empty($posterPath)) {
        $sql_insert = "INSERT INTO `phim` (`ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`, `trailer`, `poster`)
                       VALUES ('$tenPhim', '$quocGia', '$daoDienId', '$nam', '$doTuoi', '$moTa', '$trailer', '$posterPath')";
        if (mysqli_query($conn, $sql_insert)) {
            $phim_id_moi = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$phim_id_moi', '$theLoaiId')");
            echo "<script>alert('Thêm phim thành công!'); window.location.href='trangchu.php';</script>";
            exit();
        } else {
            $thongBao = "Lỗi SQL: " . mysqli_error($conn);
        }
    } else {
        $thongBao = "Vui lòng nhập đầy đủ thông tin và chọn ảnh Poster!";
    }
}

$daDangNhap = isset($_SESSION['user_id']) || isset($_SESSION['dangnhap']);
$tenUser    = $_SESSION['ho_ten'] ?? $_SESSION['ten_dang_nhap'] ?? $_SESSION['dangnhap'] ?? 'Admin';

// Lấy danh sách 10 phim mới nhất cho mục "Có thể bạn chưa xem"
$res_moi = mysqli_query($conn, "SELECT * FROM phim ORDER BY id DESC LIMIT 10");
$phims_moi = $res_moi ? mysqli_fetch_all($res_moi, MYSQLI_ASSOC) : [];

// Banner mặc định lấy từ phim mới nhất có ảnh & trailer (hoặc ảnh mặc định)
$banner = 'upload/banner.jpg';
$bannerTrailer = '';
if (!empty($phims_moi)) {
    $banner = getPosterPath($phims_moi[0]['poster']);
    $bannerTrailer = $phims_moi[0]['trailer'] ?? '';
}
$bannerEmbed = youtubeEmbed($bannerTrailer);

// Lấy danh sách thể loại, đạo diễn, diễn viên
$ds_the_loai = mysqli_query($conn, "SELECT * FROM the_loai");
$ds_dao_dien = mysqli_query($conn, "SELECT * FROM dao_dien");
$ds_dien_vien = mysqli_query($conn, "SELECT * FROM dien_vien LIMIT 6");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - Trang Chủ</title>
    <style>
        :root {
            --do: #e50914;
            --nen: #141414;
            --xam: #2b2b2b;
            --gap: 18px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--nen);
            color: #fff;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            padding-bottom: 60px;
        }
        a { color: inherit; text-decoration: none; }

        /* Thanh menu */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            padding: 0 40px;
            background: rgba(0, 0, 0, 0.9);
            position: sticky;
            top: 0;
            z-index: 100;
            font-size: 14px;
        }
        .navbar div { display: flex; align-items: center; gap: 20px; }
        .navbar a:hover { color: #b9b4b4; }
        .logo {
            font: 28px Impact, "Arial Narrow", sans-serif;
            letter-spacing: 2px;
            color: var(--do);
        }
        .btn-them-nhanh {
            background: var(--do);
            color: #fff;
            border: none;
            padding: 7px 14px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-them-nhanh:hover { background: #f40612; }

        /* Khung chung */
        .wrap {
            width: 92%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* Banner Hero */
        .hero {
            position: relative;
            height: 480px;
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.75);
        }
        .hero-overlay {
            position: absolute;
            bottom: 40px;
            left: 40px;
            max-width: 500px;
        }
        .hero-overlay h1 { font-size: 36px; margin-bottom: 10px; text-shadow: 2px 2px 8px #000; }
        .hero-overlay p { font-size: 15px; color: #ddd; margin-bottom: 16px; }
        .btn-play {
            background: #fff;
            color: #000;
            padding: 10px 22px;
            border-radius: 4px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }
        .btn-play:hover { background: rgba(255,255,255,0.8); }
        .hero iframe { width: 100%; height: 100%; border: 0; display: none; }
        .hero.dang-phat iframe, .hero.dang-phat .dong { display: block; }
        .hero.dang-phat img, .hero.dang-phat .hero-overlay { display: none; }
        .dong {
            display: none;
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 14px;
            border: 0;
            border-radius: 4px;
            background: rgba(0, 0, 0, .8);
            color: #fff;
            cursor: pointer;
            z-index: 10;
        }

        /* Danh sách phim theo hàng */
        .de-xuat { margin-top: 36px; }
        .de-xuat h2 { margin-bottom: 14px; font-size: 19px; color: #e5e5e5; }
        .grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px var(--gap);
        }
        .card { transition: transform 0.25s ease; cursor: pointer; }
        .card:hover { transform: scale(1.06); }
        .card .anh {
            display: block;
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            border-radius: 6px;
            background: #222;
        }
        .card p { margin-top: 8px; font-size: 14px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .card span { font-size: 12px; color: #999; }

        /* Danh sách nhân vật / diễn viên */
        .grid-nv {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            padding-bottom: 10px;
        }
        .nv-item { text-align: center; min-width: 120px; }
        .nv-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #333;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            color: var(--do);
            border: 2px solid #444;
        }

        /* Modal Thêm Phim Nhanh */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }
        .modal.hien { display: flex; }
        .modal-box {
            background: #1f1f1f;
            padding: 24px;
            border-radius: 10px;
            width: 380px;
            max-width: 95%;
            border: 1px solid #333;
        }
        .modal-box h3 { margin-bottom: 14px; color: var(--do); }
        .modal-box input, .modal-box select {
            width: 100%;
            padding: 8px 10px;
            margin: 6px 0;
            border-radius: 5px;
            border: 1px solid #444;
            background: #2b2b2b;
            color: #fff;
        }
        .modal-actions { display: flex; gap: 10px; margin-top: 12px; }
        .modal-actions button { flex: 1; padding: 9px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-luu { background: var(--do); color: #fff; }
