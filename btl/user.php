<?php
    include('connect.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đọc Truyện Tranh Online</title>
    <style>
    body{
        margin:0;
        background-color: #1e1e1e;
    }

    header{
        background-color:#1e1e1e;
    }

    .header-container{
        display:flex;
        justify-content: space-evenly;
        align-items: center;
        margin:auto;
        background-color:black;
        height: 90px;
        border-radius: 10px;
    }

    .danhmuc {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    ul {
        list-style: none;
        display: flex;
        padding: 0;
        gap: 20px;
    }

    a {
        text-decoration: none;
        font-weight: bolder;
        color: #9b9b9b;
        font-size: 16px;
        font-family: "SFProDisplay", Arial, sans-serif;
    }

    a:hover {
        color: orangered;
    }

    .logo {
        height: 70px;   
        width: 100%;
        display: block;
        
    }

    .chucnang {
        display:flex;
        gap:10px;
    
    }
    main {
        background-color: #2a2a2a;
        color: white;
        width: 80%;
        margin: auto;       
        border-radius: 10px;
    }

    .danhsach {
        display: grid;
        grid-template-columns: repeat(5, 1fr); /* 5 phim mỗi hàng */
        gap:15px;
        margin:15px
    }

    .poster {
        width: 100%;
        aspect-ratio: 2/3;
    /* tỉ lệ khung, ví dụ poster phim thường là 2:3 */
        object-fit: cover;
    /* không méo hình, tự crop vừa khung */
        border-radius: 5px;
    }

    .tenloaitruyen {
        margin:10px;
        margin-top:40px;
        font-size:x-large;
        font-weight: bold;
        font-family: arial;
    }

    .search{
        display:flex;
        width:100%;
        border-radius: 10px;
        height:30px;
    }

    .search-bar{
        width:400px;
        border-radius: 10px;
    }

    .nguoidung {
        background-color:orangered ;
        border: none;
        color: white;
        padding: 10px 20px;
        width: 100px;
        border-radius: 10px;
        font-size: 15px;
    }

    .nguoidung:hover {
        background-color:rgb(244, 106, 56) ;
        cursor:pointer;
    }

    .dangxuat {
        background-color:orangered ;
        border: none;
        color: white;
        padding: 10px 10px;
        width: 100px;
        border-radius: 10px;
        font-size: 15px;
    }

    .dangxuat:hover {
        background-color:rgb(244, 106, 56) ;
        cursor:pointer;
    }
    .timkiem{
        background-color:orangered ;
        border: none;
        color: white;
        width: 100px;
        border-radius: 10px;
    }
    .timkiem:hover{
        background-color:rgb(244, 106, 56) ;
        cursor:pointer;
    }

    .footer {
        background-color:#000;
        margin-top: 40px;
        padding: 20px 0;
    }

    .footer-container {
        width: 80%;
        margin: auto;
        text-align: center;
        color: #9b9b9b;
        font-size: 14px;
    }

    .thtin{
        color:white;
        font-family: arial;
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* 2 cột thông tin */
        gap: 15px 30px;
    }

    .hienthi{
        display: grid;
        gap: 15px 30px;
        grid-template-columns: repeat(2, 1fr);
        margin:15px
    }

    b{
        color:yellow;
    }

    .information {
        margin:auto;
    }

    </style>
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
                </ul>
            </nav>
            <form action="user.php" method="get">
                     <div class="search">
                        <input type="hidden" name="page_layout" value="timkiem">
                        <input class="search-bar" type="text" name="keyword" placeholder="Tìm Kiếm">
                        <input type="submit" value="Tìm Kiếm" class="timkiem">
                     </div>
                     <!-- value của hidden là do dev đặt dùng để điều hướng -->
                        <!-- value ở text chính là việc gửi dữ liệu do người dùng nhập vào -->
                </form>
                <form>
                    <!-- Chức năng -->
                    <div class="chucnang">
                        <div>
                            <button type="button" class="nguoidung" onclick=""</button>
                            <!-- window.location='user.php?page_layout=thongtin&id=<?php echo $_SESSION['user_id']?>'"><?php echo $_SESSION["username"]?> -->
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
            include "./user/hienthi/trangchu.php";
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