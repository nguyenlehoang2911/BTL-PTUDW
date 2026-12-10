<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thêm Truyện Mới</title>
    <style>
        main{
            width: 50%;
            margin: auto;
        }
        input, select{
            width: 100%;
            padding: 6px;
        }
    </style>
</head>
<body>

<main>
    <h1>Thêm Truyện Mới</h1>

    <form action="index.php?page_layout=themtruyen" method="post" enctype="multipart/form-data">

        <p>Tên truyện</p>
        <input name="tenphim" type="text">

        <p>Mã truyện</p>
        <input name="maphim" type="text">

        <p>Ngày xuất bản</p>
        <input name="nam" type="date" min="1900-01-01">

        <p>Độ tuổi</p>
        <input name="tuoi" type="number">

        <p>Tác giả</p>
        <input name="daodien" type="text">

        <p>Link truyện</p>
        <input name="linkphim" type="text">

        <p>Poster</p>
        <input type="file" name="fileToUpload">

        <p>Nội dung</p>
        <input name="noidung" type="text">

        <p>Quốc gia</p>
        <select name="quocgia">
            <option value="">-- Chọn quốc gia --</option>
            <?php
            $rsQG = mysqli_query($conn, "SELECT * FROM quoc_gia");
            while($qg = mysqli_fetch_assoc($rsQG)){
                echo "<option value='{$qg['id']}'>{$qg['ten_quoc_gia']}</option>";
            }
            ?>
        </select>

        <p>Thể loại</p>
        <select name="theloai">
            <option value="">-- Chọn thể loại --</option>
            <?php
            $rsTL = mysqli_query($conn, "SELECT * FROM the_loai");
            while($tl = mysqli_fetch_assoc($rsTL)){
                echo "<option value='{$tl['id']}'>{$tl['ten_the_loai']}</option>";
            }
            ?>
        </select>

        <p>Loại truyện</p>
        <select name="loaitruyen">
            <option value="">-- Chọn loại truyện --</option>
            <?php
            $rsLT = mysqli_query($conn, "SELECT * FROM loai_truyen");
            while($lt = mysqli_fetch_assoc($rsLT)){
                echo "<option value='{$lt['id']}'>{$lt['ten_loai_truyen']}</option>";
            }
            ?>
        </select>

        <br><br>
        <input type="submit" name="submit" value="Thêm Truyện">

    </form>

<?php
/* ================= XỬ LÝ THÊM ================= */
if(isset($_POST['submit'])){

    if(
        !empty($_POST['tenphim']) &&
        !empty($_POST['maphim']) &&
        !empty($_POST['nam']) &&
        !empty($_POST['tuoi']) &&
        !empty($_POST['daodien']) &&
        !empty($_POST['linkphim']) &&
        !empty($_POST['noidung']) &&
        !empty($_POST['quocgia']) &&
        !empty($_POST['theloai']) &&
        !empty($_POST['loaitruyen'])
    ){

        $tenTruyen  = $_POST['tenphim'];
        $maTruyen   = $_POST['maphim'];
        $ngayXB     = $_POST['nam'];
        $doTuoi     = $_POST['tuoi'];
        $tacGia     = $_POST['daodien'];
        $linkTruyen = $_POST['linkphim'];
        $noiDung    = $_POST['noidung'];
        $quocGia    = $_POST['quocgia'];
        $theLoai    = $_POST['theloai'];
        $loaiTruyen = $_POST['loaitruyen'];

        /* ==== UPLOAD ẢNH ==== */
        echo "1";

        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if(isset($_POST["submit"])) {
            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if($check !== false) {
                $uploadOk = 1;
            } else {
                echo "File không phải là ảnh.";
                $uploadOk = 0;
            }
        }

        if (file_exists($target_file)) {
            echo "File này đã tồn tại trên hệ thống";
            $uploadOk = 2;
        }

        if ($_FILES["fileToUpload"]["size"] > 50000000) {
            echo "File quá lớn";
            $uploadOk = 0;
        }

        if(
            $imageFileType != "jpg" &&
            $imageFileType != "png" &&
            $imageFileType != "jpeg" &&
            $imageFileType != "gif" &&
            $imageFileType != "webp"
        ){
            echo "Chỉ những file JPG, JPEG, PNG, WEBP & GIF mới được chấp nhận.";
            $uploadOk = 0;
        }

        echo "3";

        if($uploadOk == 0){
            echo "File của bạn chưa được tải lên";
        }else{

            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

                $sql = "INSERT INTO truyen
                (
                    ten_truyen,
                    ma_truyen,
                    ngay_xuat_ban,
                    do_tuoi,
                    tac_gia,
                    link_truyen,
                    poster,
                    noi_dung,
                    the_loai_id,
                    loai_truyen_id,
                    quoc_gia_id
                )
                VALUES
                (
                    '$tenTruyen',
                    '$maTruyen',
                    '$ngayXB',
                    '$doTuoi',
                    '$tacGia',
                    '$linkTruyen',
                    '$target_file',
                    '$noiDung',
                    '$theLoai',
                    '$loaiTruyen',
                    '$quocGia'
                )";

                mysqli_query($conn, $sql);

                echo "<script>
                        alert('Thêm truyện thành công');
                        window.location.href='index.php?page_layout=truyen';
                      </script>";
            }
        }

    }else{
        echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

</main>
</body>
</html>

















$sql = "INSERT INTO `phim`(`ten_phim`,`dao_dien_id`, `quoc_gia`, `nam_san_xuat`, `do_tuoi`, `mo_ta`,`duong_dan`) 
                VALUES ('$tenPhim','$daoDien','$quocGia','$ngaySanXuat','$doTuoi','$moTa','$duongDan')";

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


            <td>
                <img src="<?php echo $row['poster'] ?>" style="width:200px; height:300px;" alt=""> 
            </td>