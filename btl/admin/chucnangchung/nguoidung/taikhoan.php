<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:rgb(179, 178, 178);
        }
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
        .btn-atd{
            background-color: #2fa4e7;
            padding:10px;
        
        }
        .capnhat{
            background-color: #2fa4e7;
            border-radius:5px;
        }
        .xoa{
            background-color:red;
            border-radius:5px;
        }
    </style>
</head>
<body>
    <?php
    $sql = "SELECT 
        nd.id_nguoi_dung,
        nd.ten_dang_nhap,
        nd.mat_khau,
        nd.email,
        nd.ngay_sinh,
        nd.so_dien_thoai,
        vt.ten_vai_tro
    FROM nguoi_dung nd
    JOIN vai_tro vt ON nd.vai_tro_id = vt.id_vai_tro";

    $result = mysqli_query($conn, $sql);
?>  
    <h1>Tài khoản</h1>
    <div style="margin:20px 0;">
        <a class="btn-atd" href="admin.php?page_layout=themtaikhoan">Thêm tài khoản</a>
    </div>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Mật khẩu</th>
            <th>Email</th>
            <th>Ngày sinh</th>
            <th>Số điện thoại</th>
            <th>Vai trò</th>
            <th>Chức năng</th>
        </tr>
        <?php
           while($row = mysqli_fetch_array($result)){
        ?>
        <tr>
            <td><?php echo $row['id_nguoi_dung']?></td>
            <td><?php echo $row['ten_dang_nhap']?></td>
            <td><?php echo $row['mat_khau']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['ngay_sinh']?></td>
            <td><?php echo $row['so_dien_thoai']?></td>
            <td><?php echo $row['ten_vai_tro']?></td>
            <td>
                <a class="capnhat" href= "admin.php?page_layout=capnhattaikhoan&id=<?php echo $row['id_nguoi_dung']?>" >Cập nhật</a>
                <a class="xoa" href= "admin.php?page_layout=xoataikhoan&id=<?php echo $row['id_nguoi_dung']?>" >Xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>