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
        tr, th, td {
            border: 1px solid black;
        }
        .btn-add{
            background-color:  #2fa4e7;
            padding: 10px;
        }
        .capnhattruyen{
            background-color:  #2fa4e7;
            border-radius:5px;
        }
        .xoatruyen{
            background-color: orange;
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
            height:50px;
            padding:20px 0 0 0;
        }
    </style>
</head>
<body>
    <div class="nhom">
    <h1>Truyện</h1>
    <div style="margin:20px 0;">
        <a class="btn-add" href="index.php?page_layout=themtruyen">Thêm truyện</a>
    </div>
    <?php
       $sql = "SELECT 
        t.id_truyen,
        t.ten_truyen,
        lt.ten_loai_truyen,
        t.ma_truyen,
        t.ngay_xuat_ban,
        t.noi_dung,
        t.poster,
        tl.ten_the_loai,
        t.tac_gia,
        t.do_tuoi,
        t.duong_dan
        FROM truyen t
        JOIN loai_truyen lt ON t.loai_truyen_id = lt.id_loai_truyen
        JOIN the_loai tl ON t.the_loai_id = tl.id_the_loai";

        $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên truyện</th>
            <th>Loại truyện</th>
            <th>Mã truyện</th>
            <th>Ngày xuất bản</th>
            <th>Nội dung</th>
            <th>Poster</th>
            <th>Thể loại</th>
            <th>Tác giả</th>
            <th>Dộ tuổi</th>
            <th>Đường dẫn</th>
            <th>Chức năng</th>
        </tr>
    <?php
        while($row = mysqli_fetch_array($result)){
    ?>
        <tr>
            <td><?php echo $row['id_truyen']?></td>
            <td><?php echo $row['ten_truyen']?></td>
            <td><?php echo $row['ten_loai_truyen']?></td>
            <td><?php echo $row['ma_truyen']?></td>
            <td><?php echo $row['ngay_xuat_ban']?></td>
            <td><?php echo $row['noi_dung']?></td>
            <td><img src="<?php echo $row['poster']?>" style="width:200px ; height:100px;"></td>
            <td><?php echo $row['ten_the_loai']?></td>
            <td><?php echo $row['tac_gia']?></td>
            <td><?php echo $row['do_tuoi']?></td>
            <td><?php echo $row['duong_dan']?></td>
            <td>
                <a href="index.php?page_layout=capnhattruyen&id=<?php echo $row['id_truyen']?>" class="capnhattruyen">Cập nhật</a>
                <a href="index.php?page_layout=xoatruyen&id=<?php echo $row['id_truyen']?>" class="xoatruyen">Xóa</a>
            </td>
        </tr>
    <?php
        }
    ?>
    </table>
</div>
     <footer>
        <div class="footer-container">
            <c>© 2025 Web Truyện | Designed by You</c>
        </div>
    </footer>
</body>
</html>