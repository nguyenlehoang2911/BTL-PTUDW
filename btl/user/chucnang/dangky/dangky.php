<?php
    // Kết nối đến database
    include "../../../connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <main>
        <div class="register-box">
            <!-- Form đăng ký người dùng -->
            <form action="dangky.php" method="post">
                <h1 style="text-align: center; font-family: arial; color:white;">ĐĂNG KÝ</h1>
                <div class="register">
                    <div>
                        <div class="name">Tên Tài Khoản:</div>
                        <input class="username" type="text" name="username" placeholder="Tên đăng nhập">
                    </div>
                    <div>
                        <div class="name">Mật Khẩu:</div>
                        <input class="password" type="password" name="password" placeholder="Mật khẩu">
                    </div>
                    <div>
                        <div class="name">Nhập Lại Mật Khẩu:</div>
                        <input class="password" type="password" name="repassword" placeholder="Mật khẩu">
                    </div>
                    <div>
                        <div class="name">Email:</div>
                        <input class="email" type="email" name="email" placeholder="Email">
                    </div>
                    <div>
                        <div class="name">Số Điện Thoại:</div>
                        <input class="sdt" type="text" name="sdt" placeholder="Số Điện Thoại">
                    </div>
                    <div>
                        <div class="name">Ngày Sinh:</div>
                        <input class="date" type="date" name="date" placeholder="Năm Sinh">
                    </div>
                    <div class="button">
                        <input class="submit" type="submit" value="ĐĂNG KÝ">
                    </div>
                </div>
            </form>
            <?php
                if(isset($_POST['username']) &&
                   isset($_POST['password']) &&
                   isset($_POST['repassword']) &&
                   isset($_POST['email']) &&
                   isset($_POST['sdt']) &&
                   isset($_POST['date'])){

                    if(!empty($_POST['username']) &&
                        !empty($_POST['password']) &&
                        !empty($_POST['repassword']) &&
                        !empty($_POST['email']) &&
                        !empty($_POST['date']) &&
                        !empty($_POST['sdt'])){

                    if($_POST['password'] == $_POST['repassword']){
                        $username = $_POST['username'];
                        $password = $_POST['password'];
                        $email    = $_POST['email'];
                        $sdt      = $_POST['sdt'];
                        $date     = $_POST['date'];
                        $vaitro   = 2;
                        
                        $check = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$username'";
                        $result = mysqli_query($conn, $check);

                        if(mysqli_num_rows($result) > 0){
                            echo "<script>alert('Tên đăng nhập đã tồn tại')</script>";
                            exit;
                        }

                        $sql_nguoi_dung = "INSERT INTO `nguoi_dung`( `ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`, `ngay_sinh`, `vai_tro_id`) 
                                           VALUES ('$username',
                                                   '$password',
                                                   '$email',
                                                   '$sdt',
                                                   '$date',
                                                   '$vaitro')";
                        $result_nguoi_dung = mysqli_query($conn, $sql_nguoi_dung);

                        if($result_nguoi_dung){
                            header("location:../../../login.php");
                        }else{
                            echo "Đăng ký thất bại";
                        }
                    }else{
                        echo "<p style='color: red'>Sai mật khẩu</p>";
                    }
                   }
                } else{
                    // echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
                }
            
            ?>
    </main>
</body>
</html>
