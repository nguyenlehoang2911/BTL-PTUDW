<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .cn{
            margin: 0 0 0 1500px;
            border-radius:10px;
        }
        ul{
            list-style: none;
            display: flex;
            gap:10px;
            background-color:red;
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
                <li><a href="admin.php?page_layout=trangchu">Trang chủ</a></li>
                <li><a href="admin.php?page_layout=taikhoan">Người dùng</a></li>
                <li><a href="admin.php?page_layout=theloai">Thể loại</a></li>
                <li><a href="admin.php?page_layout=truyen">Truyện</a></li>
                <li><Button class="cn" onclick="doichedo()">?</Button></li>
            </ul>
        </nav>
    <script>
        var chedo=true;
        function doichedo(){
            if(chedo==true){
                document.getElementsByTagName("body")[0].style="background-color: rgb(60, 60, 60)";
                document.getElementsByTagName("h1")[0].style="color: white";
                var ds = document.querySelectorAll("table, tr, th, td");
                for (var i = 0; i < ds.length; i++) {
                    ds[i].style.border = "1px solid white";
                    ds[i].style.color = "white";
                }
                chedo=false;
            }else{
                document.getElementsByTagName("body")[0].style="background-color: white";
                document.getElementsByTagName("h1")[0].style="color: black";
                var ds = document.querySelectorAll("table, tr, th, td");
                for (var i = 0; i < ds.length; i++) {
                    ds[i].style.border = "1px solid black";
                    ds[i].style.color = "black";
                }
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

            }
        }
    ?>
</body>
</html>