<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="user1.css">
</head>
<body>
    <header>
        <div class="header-container">
            <!-- Danh mục -->
            <nav class="danhmuc">
                <a href="user.php?page_layout=trangchu">
                    <img class="logo" src="./img/logo.png">
                </a>
                <ul class="danhmuc-danhsach">
                    <!-- s -->
                    <li class="danhmuc-lienket">
                        <a href="user.php?page_layout=manga">Manga</a>
                    </li>
                    <li class="danhmuc-lienket">
                        <a href="user.php?page_layout=manhwa">Manhwa</a>
                    </li>
                    <li class="danhmuc-lienket">
                        <a href="user.php?page_layout=manhua">Manhua</a>
                    </li>
                    <li class="danhmuc-lienket">
                        <a href="user.php?page_layout=comic">Comic</a>
                    </li>
                </ul>
            </nav>
            <form action="user.php" method="get">
                     <input type="hidden" name="page_layout" value="timkiem">
                     <input class="search" type="text" name="keyword" placeholder="Tìm Kiếm">
                     <!-- <input type="submit" value="Tìm Kiếm"> -->
                   
                     <!-- value của hidden là do dev đặt dùng để điều hướng -->
                        <!-- value ở text chính là việc gửi dữ liệu do người dùng nhập vào -->
                </form>
                <form>
                    <!-- Chức năng -->
                    <div class="chucnang">
                        <div>
                            <button type="button" class="nguoidung" onclick="window.location='user.php?page_layout=thongtin&id=<?php echo $_SESSION['user_id']?>'"><?php echo $_SESSION["username"]?></button>
                        </div>
                        <div>
                            <!-- <button class="dangnhap" onclick="">Đăng Xuất</button> -->
                             <button type="button" class="dangxuat" onclick="window.location.href='user.php?page_layout=dangxuat'">Đăng Xuất</button>
                        </div>
                       
                    </div>
                </form>
            </div>    
    </header>
     <main class="main-content">
        <?php
        if(isset($_GET['page_layout'])){
            switch ($_GET['page_layout']) {
                case 'trangchu':
                    include "./user/hienthi/trangchu.php";
                    break;
                case 'manga':
                    include "./user/hienthi/manga.php";
                    break;
                case 'manhua':
                    include "./user/hienthi/manhua.php";
                    break;
                case 'manhwa':
                    include "./user/hienthi/manhwa.php";
                    break;
                case 'timkiem':
                    include "./user/chucnang/timkiem/timkiem.php";
                    break;
                case 'chitiettruyen':
                    include "./user/chucnang/chitiettruyen.php";
                    break;
                case 'thongtin':
                    include "./user/chucnang/thongtin/thongtin.php";
                    break;
                case 'doimatkhau':
                    include "./user/chucnang/doimatkhau/doimatkhau.php";
                    break;
                case 'themtruyen':
                    include "./user/chucnang/truyen/themtruyen.php";
                    break;
                case 'capnhattruyen':
                    include "./user/chucnang/truyen/capnhat.php";
                    break;
                case 'xemtruyen':
                    include "./user/chucnang/thongtin/hienthi.php";
                    break;
                case 'xoatruyen':
                    include "./user/chucnang/truyen/xoatruyen.php";
                    break;
                case 'dangxuat':
                    session_unset();
                    session_destroy();
                    header('location: login.php');
            }
        }else{
            include "./user/trangchu.php";
        }
        ?>
    </main>
    <footer class="footer">
        <div class="footer-container">
            <p>© 2025 Web Truyện | Designed by You</p>
        </div>
    </footer>
</body>

</html>