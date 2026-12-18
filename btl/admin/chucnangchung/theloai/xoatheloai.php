<?php
    $id = $_GET['id'];
    $sql = "DELETE FROM `the_loai` WHERE id_the_loai = '$id'";
    mysqli_query($conn,$sql);
    header("location: index.php?page_layout=theloai");
?>