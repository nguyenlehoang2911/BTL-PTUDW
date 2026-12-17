<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
     $userid=$_SESSION['user_id'];

     $sql="SELECT * FROM nguoi_dung WHERE id_nguoi_dung=$userid";
     $result = mysqli_query($conn, $sql);

     $row = mysqli_fetch_array($result);

?>
<body>
<form action="user.php?page_layout=capnhatthongtin" method="post">
    <div>
        <p>Tên Đăng Nhập</p>
        <!-- Input readonly, không cho phép sửa tên đăng nhập -->
        <input name="username" type="text" value=" <?php echo $row['ten_dang_nhap'] ?>" readonly >
    </div>

    <div>
        <p>Mật Khẩu Cũ</p>
        <input name="password" type="password" >
    </div>
    <div>
        <p>Mật Khẩu Mới</p>
        <input name="newpass" type="password" >
    </div>
    <div>
        <p>Nhập Lại Mật Khẩu</p>
        <input name="newpass1" type="password" >
    </div>
    <div>
        <p>Email</p>
        <input name="email" type="email" value="<?php echo $row['email']?>" >
    </div>
    <div>
        <p>Email</p>
        <input name="sdt" type="text" value="<?php echo $row['so_dien_thoai'] ?>">
    </div>
    <div class="button">
        <input class="submit" type="submit" value="Cập nhật">
    </div>
</form>
<?php
    if(!empty($_POST['password']) &&
       !empty($_POST['newpass']) &&
       !empty($_POST['newpass1'])){
            if($_POST['password'] == $row['mat_khau']){
                if($_POST['newpass'] == $_POST['newpass1']){
                    $matKhauMoi = $_POST['newpass'];
                    $emailMoi = $_POST['email'];
                    $sdtMoi = $_POST['sdt'];
                    echo "<script>alert('Cập nhật thành công')</script>";
                    $sqlUpdate="UPDATE nguoi_dung SET
                                mat_khau='$matKhauMoi',
                                email='$emailMoi',
                                so_dien_thoai='$sdtMoi'
                            WHERE id_nguoi_dung = $userid";
                            mysqli_query($conn,$sqlUpdate);
                }else echo "Mật khẩu không khớp";
            }else echo "Mật khẩu cũ không đúng";
    }

?>
</body>
</html>