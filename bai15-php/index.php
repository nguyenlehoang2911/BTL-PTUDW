<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            /* margin:0; */

        }
        ul{
            list-style: none;
            display: flex;
            gap: 10px;
            background-color: blue;
            padding: 20px;
        }
        a{
            text-decoration: none;
            color:white;
        }
    </style>
</head>
<body>
    <?php
        session_start();
        if(isset($_SESSION['dangnhap'])){
            header("location: trangchu.php" && $_SESSION['dangnhap'] == "thanhcong");
        }
        include 'connect.php';
    ?>
    <header>
        <nav>
            <ul>
                <li><a href="index.php?page_layout=trangchu">Trang chu</a></li>
                <li><a href="index.php?page_layout=taikhoan">Tai khoan</a></li>
                <li><a href="index.php?page_layout=danhmuc">Danh muc</a></li>
                <li><a href="index.php?page_layout=phim">Phim</a></li>
            </ul>
        </nav>
    </header>
    <?php
        // echo $_GET['page_layout'];
        if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu';
                    include 'trangchu.php';
                    break;
                case 'taikhoan';
                    include './taikhoan/taikhoan.php';
                    break;
                case 'phim';
                    include './phim/phim.php';
                    break;
                case 'danhmuc';
                    include './danhmuc/danhmuc.php';
                    break;
                case 'themtaikhoan';
                    include './taikhoan/themtaikhoan.php';
                    break;
                case 'capnhattaikhoan';
                    include './taikhoan/capnhattaikhoan.php';
                    break;
                case 'xoa';
                    include './taikhoan/xoa.php';
                    break;
                case 'themphim';
                    include './phim/themphim.php';
                    break;
                case 'capnhatphim';
                    include './phim/capnhatphim.php';
                    break;
                case 'xoaphim';
                    include './phim/xoaphim.php';
                    break;
                case 'themdanhmuc';
                    include './danhmuc/themdanhmuc.php';
                    break;
                case 'capnhatdanhmuc';
                    include './danhmuc/capnhatdanhmuc.php';
                    break;
                case 'xoadanhmuc';
                    include './danhmuc/xoadanhmuc.php';
                    break;
            }
        }
    ?>
</body>
</html>