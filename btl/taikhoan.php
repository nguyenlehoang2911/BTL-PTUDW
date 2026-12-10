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
        tr,th,td{
            border: 1px solid black;
        }
        .btn-atd{
            background-color:green;
            padding:10px;
        
        }
        .capnhat{
            background-color:green;
            border-radius:5px;
        }
        .xoa{
            background-color:red;
            border-radius:5px;
        }
    </style>
</head>
<body>
    <h1>Tai Khoan</h1>
    <div style="margin:20px 0;">
        <a class="btn-atd" href="admin.php?page_layout=themtaikhoan">Them tai khoan</a>
    </div>
    <?php
        $sql ="select * from nguoi_dung";
        $result = mysqli_query($conn,$sql);

    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Ten dang nhap</th>
            <th>Mat khau</th>
            <th>email</th>
            <th>Ngay sinh</th>
            <th>SDT</th>
            <th>Vai tro</th>
            <th>Chuc nang</th>
        </tr>
        <?php
            while($row= mysqli_fetch_array($result)){
        ?>
        <tr>
            <td><?php echo $row['id_nguoi_dung']?></td>
            <td><?php echo $row['ten_dang_nhap']?></td>
            <td><?php echo $row['mat_khau']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['ngay_sinh']?></td>
            <td><?php echo $row['so_dien_thoai']?></td>
            <td><?php echo $row['vai_tro_id']?></td>
            <td>
                <a class="capnhat" href= "admin.php?page_layout=capnhattaikhoan&id=<?php echo $row['id_nguoi_dung']?>" >Cap nhat</a>
                <a class="xoa" href= "admin.php?page_layout=xoataikhoan&id=<?php echo $row['id_nguoi_dung']?>" >Xoa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>