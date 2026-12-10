<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr, th, td {
            border: 1px solid black;
        }
        .btn-add{
            background-color: green;
            padding: 10px;
        }
        .capnhattl{
            background-color: green;
        }
        .xoatl{
            background-color: red;
        }
    </style>
</head>
<body>
    <h1>Phim</h1>
    <div style="margin:20px 0;">
        <a class="btn-add" href="index.php?page_layout=themdanhmuc">Them Phim</a>
    </div>
    <?php
        $sql = "select * from the_loai";
        $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Ten the loai</th>
            <th>Chuc nang</th>
        </tr>
    <?php
        while($row = mysqli_fetch_array($result)){
    ?>
        <tr>
            <td><?php echo $row['id_the_loai']?></td>
            <td><?php echo $row['ten_the_loai']?></td>
            <td>
                <a href="index.php?page_layout=capnhatdanhmuc&id_danh_muc=<?php echo $row['id_the_loai']?>" class="capnhattl">Cap nhat</a>
                <a href="index.php?page_layout=xoadanhmuc&id_danh_muc=<?php echo $row['id_the_loai']?>" class="xoatl">Xoa</a>
            </td>
        </tr>
    <?php
        }
    ?>
    </table>
</body>
</html>