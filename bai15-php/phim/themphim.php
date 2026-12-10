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
            height: 650px;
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
        .button{
            width: 300px;
            height: 40px;
            font-size: 100%;
            background-color: green;
            color: white;
            border-radius: 10px;
        }
        .box-1{
            width:307px;
            height:35px;
            margin-top: 30px;
            border-radius: 5px;
        }
    </style>
</head>
    <?php
        $sql_theloai = "SELECT * FROM the_loai";
        $result_theloai = mysqli_query($conn, $sql_theloai);
    ?>
    <?php
        $sql_daodien = "SELECT * FROM dao_dien";
        $result_daodien = mysqli_query($conn, $sql_daodien);
    ?>
    <h1>Them phim</h1>
<div class="container">
    <form action="index.php?page_layout=themphim" method="POST" enctype="multipart/form-data">
        <div class="box">
            <input type="text" name="tenPhim" id="thong-tin" placeholder="Ten Phim">
        </div>
        <div class="box">
            <input type="text" name="quocGia" id="thong-tin"placeholder="Quoc Gia">
        </div>
        <div class="box">
            <select name="daoDien" id="dao_dien" class="box-1">
                <?php
                    while($row = mysqli_fetch_array($result_daodien)){
                ?>
                    <option value="<?php echo $row['id_dao_dien']; ?>">
                        <?php echo $row['ho_ten']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="box">
            <select name="theLoai" id="the_loai" class="box-1">
                <?php
                    while($row = mysqli_fetch_array($result_theloai)){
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
            <input type="date" name="ngaySanXuat" id="thong-tin" placeholder="Ngay San Xuat">
        </div>
        <div class="box">
            <input type="text" name="doTuoi" id="thong-tin" placeholder="Do Tuoi">
        </div>
        <div class="box">
            <input type="text" name="moTa" id="thong-tin"placeholder="Mo Ta">
        </div>
        <div class="box">
            <input type="text" name="duongDan" id="thong-tin"placeholder="Duong Dan">
        </div>
        <div class="box">
            <input type="file" name="fileToUpload" class="box-1">
        </div>
        <div class="box">
            <input type="submit" name="submit" value="Thêm Phim" class="button">
        </div>
    </form>
    <?php
        if(isset($_POST['tenPhim']) && 
           isset($_POST['quocGia']) && 
           isset($_POST['ngaySanXuat']) && 
           isset($_POST['daoDien']) && 
           isset($_POST['doTuoi']) &&
           isset($_POST['theLoai']) &&
           isset($_POST['duongDan']) &&
           isset($_POST['moTa']) )
        {
            $tenPhim = $_POST['tenPhim'];
            $theLoai = $_POST['theLoai'];
            $quocGia = $_POST['quocGia'];
            $daoDien = $_POST['daoDien'];
            $duongDan = $_POST['duongDan'];
            $ngaySanXuat = $_POST['ngaySanXuat'];
            $doTuoi = $_POST['doTuoi'];
            $moTa = $_POST['moTa'];
            if(!empty($tenPhim) && 
                !empty($quocGia) && 
                !empty($daoDien) &&
                !empty($ngaySanXuat) && 
                !empty($doTuoi) &&
                !empty($theLoai) &&
                !empty($duongDan) &&
                !empty($moTa)){
                //người dùng nhập đủ thông tin
                
                $target_dir ="uploads/";
                $target_file = $target_dir.basename($_FILES["fileToUpload"]["name"]);

                $uploadOK = 1;
                $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

                //KIEM TRA XEM FILE CO HOP LE K 
                if(isset($_POST["submit"])){
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if($check !== false){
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
                }
                else{
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    }
                }
            $sql = "INSERT INTO `phim`(`ten_phim`,`dao_dien_id`, `quoc_gia`, `nam_san_xuat`, `do_tuoi`, `mo_ta`,`anh`,`duong_dan`) 
                VALUES ('$tenPhim','$daoDien','$quocGia','$ngaySanXuat','$doTuoi','$moTa','$target_file','$duongDan')";

                $result = mysqli_query($conn, $sql);
                
                // nếu insert thành công thì...
                if($result){

                    $idPhim = mysqli_insert_id($conn);
                              //là hàm PHP dùng để lấy ID tự tăng (AUTO_INCREMENT) của bản ghi vừa được INSERT thành công vào CSDL


                    // Thêm vào bảng trung gian phim_the_loai
                    $sql_theloai = "INSERT INTO phim_the_loai
                            (id_phim, id_the_loai)
                            VALUES ('$idPhim','$theLoai')";

                    $result_theloai = mysqli_query($conn, $sql_theloai);

            if($result_theloai){
                echo '<script>
                window.location.href="index.php?page_layout=phim";
                </script>';
            }else{
                echo "Them vao bang trung gian that bai";
            }

                }else{
                    echo "Them phim that bai";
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