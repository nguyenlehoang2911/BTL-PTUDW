<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .thongtin{

    }
</style>
<body>
    <?php
        $userid=$_SESSION['user_id'];

        $sql="SELECT nguoi_dung.*, vai_tro.ten_vai_tro
          FROM nguoi_dung 
          JOIN vai_tro
          ON nguoi_dung.vai_tro_id=vai_tro.id_vai_tro
          WHERE nguoi_dung.id_nguoi_dung=$userid";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_array($result)){

    ?>
        <div class="thongtin">
            <div>
                <p>Tên Đăng Nhập</p>
                <input name="username" type="text" value=" <?php echo $row['ten_dang_nhap'] ?>" readonly >
            </div>
            <div>
                <p>Số Điện Thoại</p>
                <input name="sdt" type="text" value="<?php echo $row['so_dien_thoai'] ?>" readonly>
            </div>
            <div>
                <p>Email</p>
                <input name="email" type="email" value="<?php echo $row['email'] ?>" readonly>
            </div>
            <div>
                <p>Vai Trò</p>
                <input name="email" type="text" value="<?php echo $row['ten_vai_tro'] ?>" readonly>
            </div>
            <div>
                <form action="user.php?page_layout=capnhatthongtin" method="post">
                    <input type="submit" value="Cập nhật">
                </form>
            </div>   
        </div>
<?php
        }
?>
</body>
</html>