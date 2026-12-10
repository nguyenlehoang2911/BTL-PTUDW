<?php
    $id = $_GET['id'];
    $sql = "DELETE FROM `nguoi_dung` WHERE id_nguoi_dung = '$id'";
    mysqli_query($conn,$sql);
    header("location: admin.php?page_layout=taikhoan");
?>