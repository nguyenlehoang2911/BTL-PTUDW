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
            height: 820px;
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
            margin:auto;
            height:920px;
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
    </style>
</head>
<body>
    <div class="nhom">
    <?php
        $sql_theloai = "SELECT * FROM the_loai";
        $result_theloai = mysqli_query($conn, $sql_theloai);
    ?>
    <?php
        $sql_loaitruyen = "SELECT * FROM loai_truyen";
        $result_loaitruyen = mysqli_query($conn, $sql_loaitruyen);
    ?>
    <h1>Thêm truyện</h1>
<div class="container">
    <form action="index.php?page_layout=themtruyen" method="POST" enctype="multipart/form-data">
        <div class="box">
            <p>Tên truyện</p>
            <input type="text" name="tentruyen" id="thong-tin" placeholder="Ten Truyen">
        </div>
        <div class="box">
            <p>Tên loại truyện</p>
            <select name="tenloaitruyen" id="loai_truyen">
                <?php
                    while($row = mysqli_fetch_array($result_loaitruyen))
                    {
                ?>
                    <option value="<?php echo $row['id_loai_truyen']; ?>">
                        <?php echo $row['ten_loai_truyen']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="box">
            <p>Mã truyện</p>
            <input type="text" name="matruyen" id="thong-tin" placeholder="Ma Truyen">
        </div>
        <div class="box">
            <p>Ngày xuất bản</p>
            <input type="date" name="ngayxuatban" id="thong-tin" placeholder="Ngay Xuat Ban">
        </div>
        <div class="box">
            <p>Nội dung</p>
            <input type="text" name="noidung" id="thong-tin" placeholder="Noi Dung">
        </div>
        <div class="box">
            <p>Poster</p>
            <input type="file" name="fileToUpload" id="thong-tin"placeholder="Poster">
        </div>
        <div class="box">
            <p>Tên thể loại</p>
            <select name="tentheloai" id="the_loai">
                <?php
                    while($row = mysqli_fetch_array($result_theloai))
                    {
                ?>
                    <option value="<?php echo $row['id_the_loai']; ?>">
                        <?php echo $row['ten_the_loai']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="box">
            <p>Tác giả</p>
            <input type="text" name="tacgia" id="thong-tin" placeholder="Tac Gia">
        </div>
        <div class="box">
            <p>Độ tuổi</p>
            <input type="text" name="dotuoi" id="thong-tin" placeholder="Do Tuoi">
        </div>
        <div class="box">
            <p>Đường dẫn</p>
            <input type="text" name="duongdan" id="thong-tin" placeholder="Duong Dan">
        </div>
        <div class="button">
            <button type="submit" name="submit">Thêm</button>
        </div>
    </form>
    <?php
        if( isset($_POST['tentruyen']) && 
            isset($_POST['tenloaitruyen']) &&
            isset($_POST['matruyen']) &&
            isset($_POST['ngayxuatban']) &&
            isset($_POST['noidung']) &&
            isset($_POST['tentheloai']) &&
            isset($_POST['tacgia']) &&
            isset($_POST['dotuoi']) &&
            isset($_POST['duongdan']))
        {
            $tentruyen = $_POST['tentruyen'];
            $tenloaitruyen = $_POST['tenloaitruyen'];
            $matruyen = $_POST['matruyen'];
            $ngayxuatban = $_POST['ngayxuatban'];
            $noidung = $_POST['noidung'];
            $tentheloai = $_POST['tentheloai'];
            $tacgia = $_POST['tacgia'];
            $dotuoi = $_POST['dotuoi'];
            $duongdan = $_POST['duongdan'];


            if( !empty($tentruyen) && 
                !empty($tenloaitruyen) && 
                !empty($matruyen) && 
                !empty($ngayxuatban) && 
                !empty($noidung) && 
                !empty($tentheloai) && 
                !empty($tacgia) &&
                !empty($dotuoi) &&
                !empty($duongdan)){

                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Kiểm tra xem file ảnh có hợp lệ không
                if(isset($_POST["submit"])) {
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if($check !== false) {
                        $uploadOk = 1;
                    } else {
                        echo "File không phải là ảnh.";
                        $uploadOk = 0;
                    }
                }

                // Kiểm tra nếu file đã tồn tại
                if (file_exists($target_file)) {
                    echo "File này đã tồn tại trên hệ thông";
                    $uploadOk = 2;
                }

                // Kiểm tra kích thước file
                // if ($_FILES["fileToUpload"]["size"] > 500000) {
                //     echo "File quá lớn";
                //     $uploadOk = 0;
                // }

                // Cho phép các định dạng file ảnh nhất định
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif" ) {
                    echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                    $uploadOk = 0;
                }
                
                #########Kết thúc xử lý ảnh
                if($uploadOk == 0){
                    echo "File của bạn chưa được tải lên";
                }else{
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {


            $sql = "INSERT INTO `truyen`(`ten_truyen`, 
            `loai_truyen_id`, 
            `ma_truyen`, 
            `ngay_xuat_ban`, 
            `noi_dung`,
            `poster`,
            `the_loai_id`,
            `tac_gia`,
            `do_tuoi`,
            `duong_dan`) 

            VALUES ('$tentruyen','$tenloaitruyen','$matruyen','$ngayxuatban','$noidung',
            '$target_file','$tentheloai','$tacgia','$dotuoi','$duongdan')";
            
                $result = mysqli_query($conn, $sql);

                if($result){
                    echo '<script>
                        window.location.href="index.php?page_layout=truyen";
                        </script>';
                    exit;
                }else{
                    echo "Them truyen that bai";
                }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }}}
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
