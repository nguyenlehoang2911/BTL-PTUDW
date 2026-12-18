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
            height: 520px;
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
            margin-bottom:20px;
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
        select{
            width: 310px;
            height: 40px;
            margin:0 0 20px 0;
            text-align: center;
            border: 1px solid black;    
            border-radius: 5px;        
        }
        p{
            margin:0 0 0 100px;
            text-align:left;
        }
        .nhom{
            width:90%;
            height:600px;
            margin:auto;
            background-color:gray;
        }
        footer{
            margin:20px 0 0 0;
        }
        .footer-container{
            text-align: center;
            background-color:black;
            color:white;
            height:50px;
            padding:20px 0 0 0;
        }
        
    </style>
</head>
<body>
    <div class="nhom">
     <?php
        $sql_vaitro = "SELECT * FROM vai_tro";
        $result_vaitro = mysqli_query($conn, $sql_vaitro);
    ?>
    <h1>Thêm tài khoản</h1>
<div class="container">
    <form action="admin.php?page_layout=themtaikhoan" method="POST">
        <div class="box">
            <p>Tên đăng nhập</p>
            <input type="text" name="tenDangNhap" id="thong-tin" placeholder="Ten Dang Nhap">
        </div>
        <div class="box">
            <p>Mật khẩu</p>
            <input type="text" name="matKhau" id="thong-tin"placeholder="Mat Khau">
        </div>
        <div class="box">
            <p>Email</p>
            <input type="email" name="email" id="thong-tin" placeholder="Email">
        </div>
        <div class="box">
            <p>Ngày sinh</p>
            <input type="date" name="ngaySinh" id="thong-tin" placeholder="Ngay Sinh">
        </div>
        <div class="box">
            <p>Số điện thoại</p>
            <input type="text" name="soDienThoai" id="thong-tin" placeholder="So Dien Thoai">
        </div>
        <div class="box">
            <p>Vai trò</p>
            <select name="vaitro" id="vai_tro">
                <?php
                    while($row = mysqli_fetch_array($result_vaitro))
                    {
                ?>
                    <option value="<?php echo $row['id_vai_tro']; ?>">
                        <?php echo $row['ten_vai_tro']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="button">
            <button>Thêm</button>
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
            if(!empty($tenDangNhap) && 
                !empty($matKhau) && 
                !empty($email) && 
                !empty($ngaysinh) &&
                !empty($sdt) &&
                !empty($vaitro)){
            $sql = "INSERT INTO `nguoi_dung`( `ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`, `ngay_sinh`,`vai_tro_id`) 
            VALUES ('$tenDangNhap','$matKhau','$email','$sdt','$ngaysinh','$vaitro')";
            
                $result = mysqli_query($conn, $sql);

                if($result){

                    echo '<script>
                        window.location.href="admin.php?page_layout=taikhoan";
                    </script>';

                    exit;
                }else{
                    echo "Them nguoi dung that bai";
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
            <c>© 2025 Web Truyện | Designed by You</c>
        </div>
    </footer>
</body>
</html>
