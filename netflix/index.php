<?php
    include('connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .anh {
        flex: 0 0 220px;
        height: 320px;
        border-radius: 12px;
        overflow: hidden;
        }

        .poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        body{
            background-color:#2f2c38;
            color:white; 
        }
       
        .danh-sach-muc{
            padding:0;
            margin:0;
            display:flex;
            list-style: none;
            padding:15px;
            gap:20px;
            align-items: center;
            
        }
        .lien-ket-muc{
            text-decoration: none;
            color:#DBDBDD
        }
        header{
            display:flex;
            justify-content:space-between;
            align-items: center;
           /* width:80%;
            margin:auto; */
        }
        .muc{
            padding:15px;
            border-radius: 25px;
            
        }
        .muc:hover{
            background-color: grey;
        }
        .logo{
            width: 10%;
            padding:0;
        }
        .avata{
            width: 80%;
            padding:0;
        }
        .dang-chon{
            background-color: #4e4b52;
        }
        .banner{
            width:100%;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 20px;
        }
        .banner-anh{
            width:95%;
            border-radius: 20px;

            
        }
        .danh-sach-the-loai{
            width:95%;
            /* background-color:red; */
            background-color:#2f2c38;
            
        }
        .danh-sach-phim{
            display:flex;
            justify-content: space-between;
        }
        /* .phim{
            display:block;
            justify-content: space-between;
            gap:20px;
        } */
        .phim-poster{
            width:24%;
            height:50vh;
            border-radius: 15px;
            background-color: aliceblue;
        }
        .phim-poster:hover{

            cursor: pointer;
        }
        .danh-sach-the-loai{
            margin:20px auto;
        }
        .nhan-vat-poster{
            width: 12%;
            aspect-ratio: 1 / 1;
            border-radius: 50%;
        }
        footer{
            display:flex;
            justify-content:space-around;
            align-items: center;
        }
        .danh-sach-thong-tin{
            width:100%;
            display:flex;
            justify-content:space-around;
            align-items: center;
        }
        .thong-tin{
            display:flex;
            gap: 50px;
        }
        h5{
            font-family: arial;
            font-weight: 200;
        }
    </style>
</head>
<body>
    <header>
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="./anh/logo/Netflix-Logo-1536x864.png">
                <li class="muc dang-chon"><a href="index.php?page_layout=trangchu" class="lien-ket-muc">Trang chủ</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Nhân vật</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Series</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Phim</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Mới&Phổ biến</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Netflix của tôi</a></li>
                <li class="muc"><a href="#" class="lien-ket-muc">Duyệt tìm theo ngôn ngữ</a></li>           
            </ul>
        </nav>
            <div clas="chuc-nang">
                <div class="tim-kiem"></div>
                <div class="thong-tin">
                    <img class="avata" src="./anh/logo/logo1.jpg">
                </div>
            </div>
    </header>
    <main>
        <div onclick="xemTrailer(0)" class="banner">
            <img class="banner-anh" src="./anh/hoat-hinh/labrador.jpg">
        </div>

        <div style="display: none;" class="banner">
            <iframe class="trailer" width="100%" height="700px"  src="https://www.youtube.com/embed/OuNo8Tkb3lI?si=bAExUI65U_MdnaY5" 
            title="YouTube video player" frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        
                
        <?php
            if(isset($_GET['page_layout'])){
                switch ($_GET['page_layout']){
                    case 'trangchu':
                        include "trangchu.php";
                        break;
                }
            }
        ?>

    </main>
    <footer>
        <div class="danh-sach-thong-tin">
            <div class="thong-tin">

                <div class="noi-dung-thong-tin">
                    <h5>Mô tả âm thanh</h5>
                    <h5>Việc làm</h5>
                    <h5>Tùy chọn cookie</h5>
                </div>

                <div class="noi-dung-quyen">
                    <h5>Thẻ quà tặng</h5>
                    <h5>Điều khoản sử dụng</h5>
                    <h5>Thông tin doanh nghiệp</h5>
                </div>

                <div class="noi-dung-dieu-khoan">
                    <h5>Trung tâm đa phương tiện</h5>
                    <h5>Quyền riêng tư</h5>
                    <h5>Liên hệ với chúng tôi</h5>
                </div>

                <div class="noi-dung-lien-he">
                    <h5>Quan hệ với nhà đầu tư</h5>
                    <h5>Thông báo pháp lý</h5>
                </div>

            </div>
        </div>
    </footer>
    <script src="./script1.js">
    </script>
</body>
</html>