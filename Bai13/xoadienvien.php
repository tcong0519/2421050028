<?php 
    $id =$_GET['id'];
    $sql  = "DELETE FROM `dien_vien` WHERE id = '$id'";
    mysqli_query($conn,$sql);
    header("Location: index.php?page_layout=dienvien");
?>