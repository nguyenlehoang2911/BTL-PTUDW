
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
        .cn{
            width:20px;
            height:20px;
            background-color:white;
        }
        .container{
            height: 400px;
        }
        form{
            width: 500px;
            height: 500px;
            margin: auto;
            text-align: center;
            border: 1px solid black;
            border-radius: 10px;
            background-color: orange;
        }
        .button{
            
            margin: auto;
        }
        #thong-tin{
            width: 300px;
            height: 30px;
            margin-top: 30px;
            border-radius: 5px;
        }
        #gioi-tinh{
            width: 50px;
            height: 15px;
            margin-top: 10px;
        }
        .gt{
            text-align: center;
        }
        .button{
            text-align: center;
            margin-top: 20px;
        }
        button{
            width: 300px;
            height: 40px;
            font-size: 100%;
            background-color: green;
            color: white;
            border-radius: 10px;
        }
        .nhom{
            width:90%;
            height:700px;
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
    <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM nguoi_dung WHERE id_nguoi_dung = '$id'";
        $result = mysqli_query($conn,$sql);
        $nguoiDung = mysqli_fetch_assoc($result);
    ?>
    <h1>Cập nhật tài khoản</h1>
    <div class="container">
        <form action="admin.php?page_layout=capnhattaikhoan&id=<?php echo $id; ?>" method="POST">
        <div class="box">
            <input type="text" name="tenDangNhap" id="thong-tin" placeholder="Ten Dang Nhap">
        </div>
        <div class="box">
            <input type="text" name="matKhau" id="thong-tin"placeholder="Mat Khau">
        </div>
        <div class="box">
            <input type="email" name="email" id="thong-tin" placeholder="Email">
        </div>
        <div class="box">
            <input type="date" name="ngaySinh" id="thong-tin" placeholder="Ngay Sinh">
        </div>
        <div class="box">
            <input type="text" name="soDienThoai" id="thong-tin" placeholder="So Dien Thoai">
        </div>
        <div class="box">
            <input type="text" name="vaitro" id="thong-tin" placeholder="Vai tro">
        </div>
        <div class="button">
            <button>Cập nhật</button>
        </div>
        </form>
        <?php
        if(isset($_POST['tenDangNhap']) && 
           isset($_POST['matKhau']) && 
           isset($_POST['email']) &&
           isset($_POST['ngaySinh']) &&
           isset($_POST['soDienThoai']) &&
           isset($_POST['vaitro']))
        {
            $tenDangNhap = $_POST['tenDangNhap'];
            $matKhau = $_POST['matKhau'];
            $email = $_POST['email'];
            $ngaysinh = $_POST['ngaySinh'];
            $sdt = $_POST['soDienThoai'];
            $vaitro = $_POST['vaitro'];
            if( !empty($tenDangNhap) && 
                !empty($matKhau) && 
                !empty($email) && 
                !empty($ngaysinh) &&
                !empty($sdt) &&
                !empty($vaitro)){
            $sql = "UPDATE `nguoi_dung` SET `ten_dang_nhap`='$tenDangNhap',`mat_khau`='$matKhau',`email`='$email'
            ,`ngay_sinh`='$ngaysinh',`so_dien_thoai`='$sdt',`vai_tro_id`='$vaitro' WHERE id_nguoi_dung='$id'";
            
                $result = mysqli_query($conn, $sql);

                if($result){
                    echo '<script>
                        window.location.href="admin.php?page_layout=taikhoan";
                    </script>';

                    exit;
                }else{
                    echo "Cap nhat nguoi dung that bai";
                }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
        ?>
    </div>
    </div>
     <footer>
        <div class="footer-container">
            <p>© 2025 Web Truyện | Designed by You</p>
        </div>
    </footer>
</body>
</html>
