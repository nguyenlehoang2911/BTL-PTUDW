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
        .capnhatphim{
            background-color: green;
        }
        .xoaphim{
            background-color: red;
        }
    </style>
</head>
<body>
    <h1>Phim</h1>
    <div style="margin:20px 0;">
        <a class="btn-add" href="index.php?page_layout=themphim">Them Phim</a>
    </div>
    <?php
        $sql = "SELECT * from phim p
        join dao_dien dd
        on p.dao_dien_id = dd.id_dao_dien
        join phim_the_loai ptl
        on p.id_phim = ptl.id_phim
        join the_loai tl
        on tl.id_the_loai = ptl.id_the_loai";
        $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Ten phim</th>
            <th>Quoc gia</th>
            <th>Dao dien id</th>
            <th>Nam san xuat</th>
            <th>Do tuoi</th>
            <th>Mo ta</th>
            <th>Ten The Loai</th>
            <th>Poster</th>
            <th>Duong dan</th>
            <th>Chuc nang</th>
        </tr>
    <?php
        while($row = mysqli_fetch_array($result)){
    ?>
        <tr>
            <td><?php echo $row['id_phim']?></td>
            <td><?php echo $row['ten_phim']?></td>
            <td><?php echo $row['quoc_gia']?></td>
            <td><?php echo $row['ho_ten']?></td>
            <td><?php echo $row['nam_san_xuat']?></td>
            <td><?php echo $row['do_tuoi']?></td>
            <td><?php echo $row['mo_ta']?></td>
            <td><?php echo $row['ten_the_loai']?></td>
            <td><img src="<?php echo $row['anh']?>" style="width:200px; height:300px;" alt=""></td>
            <td><?php echo $row['duong_dan']?></td>
            <td>
                <a href="index.php?page_layout=capnhatphim&id=<?php echo $row['id_phim']?>" class="capnhatphim">Cap nhat</a>
                <a href="index.php?page_layout=xoaphim&id=<?php echo $row['id_phim']?>" class="xoaphim">Xoa</a>
            </td>
        </tr>
    <?php
        }
    ?>
    </table>
</body>
</html>