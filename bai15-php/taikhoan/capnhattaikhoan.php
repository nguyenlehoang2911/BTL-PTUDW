<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
        }
        .container{
            height: 400px;
        }
        form{
            width: 500px;
            height: 450px;
            margin: auto;
            text-align: center;
            border: 1px solid black;
            border-radius: 10px;
            background-color: wheat;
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
    </style>
</head>
<body>
    <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM nguoi_dung WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        $nguoiDung = mysqli_fetch_assoc($result);
    ?>
    <h1>Cap nhat tai khoan</h1>
<div class="container">
    <form action="index.php?page_layout=capnhattaikhoan&id=<?php echo $id?>" method="POST">
        <div class="box">
            <input type="text" name="tenDangNhap" id="thong-tin" placeholder="Ten Dang Nhap" value="<?php echo $nguoiDung['ten_dang_nhap']?>">
        </div>
        <div class="box">
            <input type="text" name="matKhau" id="thong-tin"placeholder="Mat Khau" value="<?php echo $nguoiDung['mat_khau']?>">
        </div>
        <div class="box">
            <input type="email" name="email" id="thong-tin" placeholder="Email" value="<?php echo $nguoiDung['email']?>">
        </div>
        <div class="box">
            <input type="date" name="ngaySinh" id="thong-tin" placeholder="Ngay Sinh" value="<?php echo $nguoiDung['ngay_sinh']?>">
        </div>
        <div class="box">
            <input type="text" name="soDienThoai" id="thong-tin" placeholder="So Dien Thoai" value="<?php echo $nguoiDung['so_dien_thoai']?>">
        </div>
        <div class="gt">
            <input type="radio" name="gioiTinh" id="gioi-tinh" value="1" <?php echo $nguoiDung['gioi_tinh']==true?"checked":"" ?>>Nam
            <input type="radio" name="gioiTinh" id="gioi-tinh" value="0" <?php echo $nguoiDung['gioi_tinh']==false?"checked":"" ?>>Nữ
        </div>
        <div class="button">
            <button>Cap nhat</button>
        </div>
    </form>
    <?php
        if(isset($_POST['tenDangNhap']) && 
           isset($_POST['matKhau']) && 
           isset($_POST['email']) && 
           isset($_POST['ngaySinh']) &&
           isset($_POST['soDienThoai']) &&
           isset($_POST['gioiTinh']))
        {
            $tenDangNhap = $_POST['tenDangNhap'];
            $matKhau = $_POST['matKhau'];
            $email = $_POST['email'];
            $ngaysinh = $_POST['ngaySinh'];
            $sdt = $_POST['soDienThoai'];
            $gioitinh = $_POST['gioiTinh'];
            if(!empty($tenDangNhap) && 
                !empty($matKhau) && 
                !empty($email) && 
                !empty($ngaysinh) &&
                !empty($sdt)){
                //người dùng nhập đủ thông tin
                
                $sql = "UPDATE nguoi_dung SET
                    ten_dang_nhap='$tenDangNhap',
                    mat_khau='$matKhau',
                    email='$email',
                    so_dien_thoai='$sdt',
                    gioi_tinh='$gioitinh',
                    ngay_sinh='$ngaysinh'
                WHERE id='$id'";


                $result = mysqli_query($conn, $sql);

                if($result){

                    header("location: index.php?page_layout=taikhoan");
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
</body>
</html>