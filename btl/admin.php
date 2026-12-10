<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        ul{
            list-style: none;
            display: flex;
            gap:10px;
            background-color:blue;
            padding:20px;
        }

        a{
            text-decoration:none;
            color:white;
        }

    </style>

</head>
<body>

    <?php
        session_start();
        if(isset($_SESSION['dangnhap'])){
            header("location: admin.php" && $_SESSION['dangnhap']=="thanhcong");
        }
        include 'connect.php';
    ?>
    <header>
        <nav>
            <ul>
                <li><a href="admin.php?page_layout=trangchu">Trang Chu</a></li>
                <li><a href="admin.php?page_layout=taikhoan">Nguoi dung</a></li>
                <li><a href="admin.php?page_layout=theloai">The loai</a></li>
                <li><a href="admin.php?page_layout=truyen">Truyen</a></li>
            </ul>
        </nav>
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

            }
        }
    ?>
</body>
</html>