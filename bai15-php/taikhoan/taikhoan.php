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
        .capnhat{
            background-color: green;
        }
        .xoa{
            background-color: red;
        }
    </style>
</head>
<body>
    <h1>Tai khoan</h1>
    <div style="margin:20px 0;">
        <a class="btn-add" href="index.php?page_layout=themtaikhoan">Them tai khoan</a>
    </div>
    <?php
        $sql = "select * from nguoi_dung";
        $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Ten dang nhap</th>
            <th>Email</th>
            <th>Ngay sinh</th>
            <th>So dien thoai</th>
            <th>Gioi tinh</th>
            <th>Chuc nang</th>
        </tr>
    <?php
        while($row = mysqli_fetch_array($result)){
    ?>
        <tr>
            <td><?php echo $row['id']?></td>
            <td><?php echo $row['ten_dang_nhap']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['ngay_sinh']?></td>
            <td><?php echo $row['so_dien_thoai']?></td>
            <td><?php echo $row['gioi_tinh']==true?"Nam":"Nu" ?></td>
            <td>
                <a href="index.php?page_layout=capnhattaikhoan&id=<?php echo $row['id']?>" class="capnhat">Cap nhat</a>
                <a href="index.php?page_layout=xoa&id=<?php echo $row['id']?>" class="xoa">Xoa</a>
            </td>
        </tr>
    <?php
        }
    ?>
    </table>
</body>
</html>