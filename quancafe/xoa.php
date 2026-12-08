<?php
include 'kiemtra.php';
$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM dat_ban WHERE id=$id");
header("Location: quanly.php");
