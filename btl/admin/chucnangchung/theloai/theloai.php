<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:rgb(60, 60, 60);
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
            background-color:orange;
            border-radius:5px;
        }
        .nhom{
            width:90%;
            margin:auto;
            background-color:gray;
        }
        footer{
            margin:20px 0 0 0;
        }
        .footer-container{
            background-color:black;
            color:white;
            text-align:center;
            height:70px;
            padding:20px 0 0 0;
        }
    </style>
    
</head>
<body>
    <div class="nhom">
    <h1>Thể loại</h1>
    <div style="margin:20px 0;">
        <a class="btn-atd" href="index.php?page_layout=themtheloai">Thêm thể loại</a>
    </div>
    <?php
        $sql ="select * from the_loai";
        $result = mysqli_query($conn,$sql);

    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Thể loại</th>
            <th>Chức năng</th>
        </tr>
        <?php
            while($row= mysqli_fetch_array($result)){
        ?>
        <tr>
            <td><?php echo $row['id_the_loai']?></td>
            <td><?php echo $row['ten_the_loai']?></td>
            <td>
                <a class="capnhat" href= "index.php?page_layout=capnhattheloai&id=<?php echo $row['id_the_loai']?>" >Cập nhật</a>
                <a class="xoa" href= "index.php?page_layout=xoatheloai&id=<?php echo $row['id_the_loai']?>" >Xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</div>
    <footer>
        <div class="footer-container">
            <p>© 2025 Web Truyện | Designed by You</p>
        </div>
    </footer>
</body>
</html>