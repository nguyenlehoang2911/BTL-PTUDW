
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
            height: 540px;
            margin: auto;
            text-align: center;
            border: 1px solid black;
            border-radius: 10px;
            background-color: orange;
        }
        .button{
            
            margin: auto;
        }
        p{
            margin:10px 0 0 100px;
            text-align:left;
        }
        #thong-tin{
            width: 300px;
            height: 30px;
            margin:0 0 10px 0;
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
            height:50px;
            padding:20px 0 0 0;
        }
        select{
            width: 310px;
            height: 40px;
            margin:0 0 20px 0;
            text-align: center;
            border: 1px solid black;    
            border-radius: 5px;        
        }
        
    </style>
</head>
<body>
    <div class="nhom">
         <?php
        $sql_vaitro = "SELECT * FROM vai_tro";
        $result_vaitro = mysqli_query($conn, $sql_vaitro);
    ?>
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
            <p>Tên đăng nhập</p>
           <input type="text" name="tenDangNhap" id="thong-tin" value="<?php echo $nguoiDung['ten_dang_nhap']; ?>">
        </div>
        <div class="box">
            <p>Mật khẩu</p>
            <input type="text" name="matKhau" id="thong-tin" value="<?php echo $nguoiDung['mat_khau']; ?>">
        </div>
        <div class="box">
            <p>Email</p>
           <input type="text" name="email" id="thong-tin" value="<?php echo $nguoiDung['email']; ?>">
        </div>
        <div class="box">
            <p>Ngày sinh</p>
            <input type="date" name="ngaySinh" id="thong-tin" value="<?php echo $nguoiDung['ngay_sinh']; ?>">
        </div>
        <div class="box">
            <p>Số điện thoại</p>
            <input type="text" name="soDienThoai" id="thong-tin" value="<?php echo $nguoiDung['so_dien_thoai']; ?>">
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
            <c>© 2025 Web Truyện | Designed by You</c>
        </div>
    </footer>
</body>
</html>
