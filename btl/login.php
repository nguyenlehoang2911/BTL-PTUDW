<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <style>
                body{
            background-image: url('img/bg.png'); /* đường dẫn tới ảnh */
            background-repeat: no-repeat;   /* không lặp lại ảnh */
            background-size: cover;         /* ảnh phủ toàn bộ màn hình */
            background-position: center;    /* căn giữa ảnh */

            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
       }
       .login-box{
            width:1000px;
            margin:auto;
       }
        form{
            width:40%;
            border: 1px solid grey;
            margin:auto;
            margin-top:0px;  
            border-radius: 20px;
            height:350px;
        }
        .button{
            text-align: center;
            margin-top:15px 
        }
        .submit{
            background-color: #F58220;
            border:none;
            width:311px;
            height:44px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 30px;
            color:white;
        }
        .submit:hover{
            background-color:rgb(255, 115, 0);
            cursor: pointer;
            
        }
       .login{
            display: flex;
            flex-direction: column;   
            align-items: center;      
            justify-content: center;  
            gap:10px;
       }
       .username{
            width:300px;
            height:40px;
            border:none;
            border-radius: 30px;
            padding-left: 13px;
            font-size: 17px;
           
       }
       .password{
            width:300px;
            height:40px;
            border:none;
            border-radius: 30px;
            padding-left: 13px;
            font-size: 17px;
       }
       .forgot-regis{
            text-decoration:none;
            padding-top: 15px;
            display:flex;
            justify-content:space-around ;
            text-align: center;
            
       }
       a{
            text-decoration: none;
            color:grey;
       }
       a:hover{
        color:white;
       }
        
    </style>
</head>
<body>
    <div class="login-box">
        <!-- Form đăng nhập -->
        <form action="login.php" method="post">
            <h1 style="text-align: center; font-family: arial; color:white; padding-top:20px;">ĐĂNG NHẬP</h1>
            <div class="login">
                <div>
                    <input class="username" type="text" name="username" placeholder="Tên đăng nhập">
                </div>
                <div>
                    <input class="password" type="password" name="password" placeholder="Mật khẩu">
                </div>
            </div>
            <div class="forgot-regis">
                <!-- Link đến trang đăng ký và quên mật khẩu -->
                <a href="/btl/user/chucnang/dangky/dangky.php">Đăng Ký</a>
                <a href="/btl/user/chucnang/quenmk/quenmk.php">Quên Mật Khẩu ?</a>        
            </div>
            <div class="button">
                <input class="submit" type="submit" value="Đăng nhập">
            </div>
        </form>
    </div>

    <?php
        // Kết nối database
        include('connect.php');

        // Kiểm tra dữ liệu POST từ form
        if (isset($_POST['username']) && isset($_POST['password'])) {

            // Nếu username hoặc password rỗng
            if (empty($_POST['username']) || empty($_POST['password'])) {
                echo "Vui lòng nhập đầy đủ thông tin";
            } else {

                // Lấy dữ liệu từ form
                $tenDangNhap = $_POST['username'];
                $matKhau = $_POST['password'];
                

                // Truy vấn kiểm tra username và password trong DB
                $sql = "SELECT * FROM nguoi_dung 
                        WHERE ten_dang_nhap = '$tenDangNhap' 
                        AND mat_khau = '$matKhau'";

                $result = mysqli_query($conn, $sql);

                // Nếu tìm thấy người dùng
                if (mysqli_num_rows($result) > 0) {

                    // Bắt đầu session để lưu thông tin đăng nhập
                    session_start();

                    $row = mysqli_fetch_assoc($result);

                    // Lưu username, id và vai trò vào session
                    $_SESSION["username"] = $tenDangNhap;
                    $_SESSION["vai_tro_id"] = $row['vai_tro_id'];
                    $_SESSION["user_id"]   = $row['id'];


                    // Chuyển hướng theo vai trò
                    if ($_SESSION["vai_tro_id"] == "1") {
                        // Admin
                        header('Location: admin.php');
                    } else if ($_SESSION["vai_tro_id"] !== "1") {
                        // User bình thường
                        header('Location: user.php?page_layout=trangchu');
                    }
                    exit;

                } else {
                    // Nếu username hoặc password không đúng
                    echo "<script>alert('Tên đăng nhập hoặc mật khẩu không chính xác!')</script>";
                }
            }
        }
    ?>
</body>
</html>
