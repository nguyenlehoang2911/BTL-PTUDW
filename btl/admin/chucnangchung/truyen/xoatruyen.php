<?php
    $id = $_GET['id'];
    $sql = "DELETE FROM `truyen` WHERE id_truyen = '$id'";
    mysqli_query($conn,$sql);
    header("location: index.php?page_layout=truyen");
?>