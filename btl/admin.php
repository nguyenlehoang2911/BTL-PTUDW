<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['vai_tro_id'] !== '1') {
    header('Location: login.php');
    exit();
}

include('connect.php');
?>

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
            border-radius:10px;
        }
        ul{
            list-style: none;
            display: flex;
            gap:10px;
            background-color:black;
            padding:20px;
        }

        a{
            text-decoration:none;
            color:red;
        }

        header{
            width:90%;
            margin:auto;
        }
        .ko{
            border:1px solid black;
            border-radius:7px;
            background-color:red;
            color:black;
            padding:5px;
            margin:0 0 0 750px;
        }
        .ok{
            border:1px solid black;
            border-radius:7px;
            background-color:red;
            color:black;
            padding:5px;
        }


    </style>

</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="admin.php?page_layout=trangchu">Trang chủ</a></li>
                <li><a href="admin.php?page_layout=taikhoan">Người dùng</a></li>
                <li><a href="admin.php?page_layout=theloai">Thể loại</a></li>
                <li><a href="admin.php?page_layout=truyen">Truyện</a></li>
                <li><a class="ko" href="admin.php?page_layout=capnhatthongtin">Đổi mật khẩu</a></li>
                <li><a class="ok" href="login.php">Đăng xuất</a></li>
                <li><Button class="cn" onclick="doichedo()">?</Button></li>
            </ul>
        </nav>
    <script>
        var chedo=true;
        function doichedo(){
            if(chedo==true){
                document.getElementsByTagName("body")[0].style="background-color: white";
                
                
                chedo=false;
            }else{
                
                document.getElementsByTagName("body")[0].style="background-color: rgb(60, 60, 60)";
                
                chedo=true;
            }
        }
    </script>
    </header>

    <?php
        // echo $_GET['page_layout'];
        if(isset($_GET['page_layout'])){
            $page= $_GET['page_layout'];
            switch($page){
                case'trangchu';
                    include '../btl/user/hienthi/trangchu.php';
                    break;
                case'taikhoan';
                    include '../btl/admin\chucnangchung/nguoidung/taikhoan.php';
                    break;
                case'theloai';
                    include '../btl/admin\chucnangchung/theloai/theloai.php';
                    break;
                case'truyen';
                    include '../btl/admin\chucnangchung/truyen/truyen.php';
                    break;
                case'themtaikhoan';
                    include '../btl/admin\chucnangchung/nguoidung/themtaikhoan.php';
                    break;
                case'capnhattaikhoan';
                    include '../btl/admin\chucnangchung/nguoidung/capnhat.php';
                    break;
                case'xoataikhoan';
                    include '../btl/admin\chucnangchung/nguoidung/xoa.php';
                    break;
                case'xoatruyen';
                    include '../btl/admin\chucnangchung/truyen/xoatruyen.php';
                    break;
                case'themtruyen';
                    include '../btl/admin\chucnangchung/truyen/themtruyen.php';
                    break;
                case'capnhattruyen';
                    include '../btl/admin\chucnangchung/truyen/capnhattruyen.php';
                    break;
                case'themtheloai';
                    include '../btl/admin\chucnangchung/theloai/themtheloai.php';
                    break;
                case'xoatheloai';
                    include '../btl/admin\chucnangchung/theloai/xoatheloai.php';
                    break;
                case'capnhattheloai';
                    include '../btl/admin\chucnangchung/theloai/capnhattheloai.php';
                    break;
                case'capnhatthongtin';
                    include '../btl/user/chucnang/capnhatthongtin/capnhatthongtin.php';
                    break;
            }
        }
    ?>
</body>
</html>