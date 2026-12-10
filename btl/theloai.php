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
    <h1>The loai</h1>
    <div style="margin:20px 0;">
        <a class="btn-atd" href="admin.php?page_layout=themtheloai">Them the loai</a>
    </div>
    <?php
        $sql ="select * from the_loai";
        $result = mysqli_query($conn,$sql);

    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>The Loai</th>
           <th>Chuc nang</th>
        </tr>
        <?php
            while($row= mysqli_fetch_array($result)){
        ?>
        <tr>
            <td><?php echo $row['id_the_loai']?></td>
            <td><?php echo $row['ten_the_loai']?></td>
            <td>
                <a class="capnhat" href= "admin.php?page_layout=capnhattheloai&id=<?php echo $row['id_the_loai']?>" >Cap nhat</a>
                <a class="xoa" href= "admin.php?page_layout=xoatheloai&id=<?php echo $row['id_the_loai']?>" >Xoa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>