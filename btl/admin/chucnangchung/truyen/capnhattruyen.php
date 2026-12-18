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
        $id = $_GET['id'];
    ?>
    
    <?php
        $sql_theloai = "SELECT * FROM the_loai";
        $result_theloai = mysqli_query($conn, $sql_theloai);
    ?>
    <?php
        $sql_loaitruyen = "SELECT * FROM loai_truyen";
        $result_loaitruyen = mysqli_query($conn, $sql_loaitruyen);
    ?>
    <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM truyen WHERE id_truyen = '$id'";
        $result = mysqli_query($conn,$sql);
        $nguoiDung = mysqli_fetch_assoc($result);
    ?>
    <h1>Cập nhật truyện</h1>
<div class="container">
    <form action="index.php?page_layout=capnhattruyen" method="POST" enctype="multipart/form-data">
        <div class="box">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        </div>
        <div class="box">
            <p>Tên truyện</p>
            <input type="text" name="tentruyen" id="thong-tin" value="<?php echo $nguoiDung['ten_truyen']; ?>">
        </div>
        <div class="box">
            <p>Tên loại truyện</p>
            <select name="tenloaitruyen" id="loai_truyen">
                <?php
                    while($row = mysqli_fetch_array($result_loaitruyen))
                    {
                ?>
                    <option value="<?php echo $row['id_loai_truyen']; ?>"
                        <?php
                        if ($row['id_loai_truyen'] == $nguoiDung['loai_truyen_id']) {
                            echo "selected";
                        }
                        ?>>
                            <?php echo $row['ten_loai_truyen']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="box">
            <p>Mã truyện</p>
            <input type="text" name="matruyen" id="thong-tin" value="<?php echo $nguoiDung['ma_truyen']; ?>">
        </div>
        <div class="box">
            <p>Ngày xuất bản</p>
            <input type="text" name="ngayxuatban" id="thong-tin" value="<?php echo $nguoiDung['ngay_xuat_ban']; ?>">
        </div>
        <div class="box">
            <p>Nội dung</p>
            <input type="text" name="noidung" id="thong-tin" value="<?php echo $nguoiDung['noi_dung']; ?>">
        </div>
        <div class="box">
            <p>Poster</p>
            <input type="file" name="poster" id="thong-tin"placeholder="Poster">
        </div>
        <div class="box">
            <p>Tên thể loại</p>
            <select name="tentheloai" id="the_loai">
                <?php
                    while($row = mysqli_fetch_array($result_theloai))
                    {
                ?>
                    <option value="<?php echo $row['id_the_loai']; ?>"
                        <?php
                        if ($row['id_the_loai'] == $nguoiDung['the_loai_id']) {
                            echo "selected";
                        }
                        ?>>
                            <?php echo $row['ten_the_loai']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="box">
            <p>Tác giả</p>
            <input type="text" name="tacgia" id="thong-tin" value="<?php echo $nguoiDung['tac_gia']; ?>">
        </div>
        <div class="box">
            <p>Độ tuổi</p>
            <input type="text" name="dotuoi" id="thong-tin" value="<?php echo $nguoiDung['do_tuoi']; ?>">
        </div>
        <div class="box">
            <p>Đường dẫn</p>
            <input type="text" name="duongdan" id="thong-tin" value="<?php echo $nguoiDung['duong_dan']; ?>">
        </div>
        <div class="button">
            <button type="submit" name="submit">Cập nhật</button>
        </div>
    </form>
    <?php
        if (isset($_POST['submit'])) {

            $id = $_POST['id'];

            $tentruyen = $_POST['tentruyen'];
            $tenloaitruyen = $_POST['tenloaitruyen'];
            $matruyen = $_POST['matruyen'];
            $ngayxuatban = $_POST['ngayxuatban'];
            $noidung = $_POST['noidung'];
            $tentheloai = $_POST['tentheloai'];
            $tacgia = $_POST['tacgia'];
            $dotuoi = $_POST['dotuoi'];
            $duongdan = $_POST['duongdan'];
            
            if (
            !empty($tentruyen) &&
            !empty($tenloaitruyen) &&
            !empty($matruyen) &&
            !empty($ngayxuatban) &&
            !empty($noidung) &&
            !empty($tentheloai) &&
            !empty($tacgia) &&
            !empty($dotuoi) &&
            !empty($duongdan)
            ) {

                if (!empty($_FILES['poster']['name'])) {

                $poster = "uploads/" . basename($_FILES['poster']['name']);

                move_uploaded_file(
                    $_FILES['poster']['tmp_name'],
                    $poster
                );

                } else {

                    // Giữ nguyên poster cũ
                    $poster = $nguoiDung['poster'];

                }


                $sql = "UPDATE truyen SET
                ten_truyen='$tentruyen',
                loai_truyen_id='$tenloaitruyen',
                ma_truyen='$matruyen',
                ngay_xuat_ban='$ngayxuatban',
                noi_dung='$noidung',
                the_loai_id='$tentheloai',
                tac_gia='$tacgia',
                do_tuoi='$dotuoi',
                duong_dan='$duongdan',
                poster='$poster'
                WHERE id_truyen='$id'";

                $result = mysqli_query($conn, $sql);

                if ($result) {

                    echo '<script>
                        window.location.href="index.php?page_layout=truyen";
                    </script>';

                    exit;

                } else {

                    echo "Cập nhật truyện thất bại: " . mysqli_error($conn);

                }

                } else {

                    echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin</p>";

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
