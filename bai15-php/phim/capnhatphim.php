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
            height: 550px;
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
        button{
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
        .button{
            width: 300px;
            height: 40px;
            font-size: 100%;
            background-color: green;
            color: white;
            border-radius: 10px;
        }
        
    </style>
</head>
<body>
    <?php
        $sql_theloai = "SELECT * FROM the_loai";
        $result_theloai = mysqli_query($conn, $sql_theloai);
    ?>
    <?php
        $sql_daodien = "SELECT * FROM dao_dien";
        $result_daodien = mysqli_query($conn, $sql_daodien);
    ?>
    <?php
        $id = $_GET['id'];
        $sql = "SELECT * from phim p
        join dao_dien dd
        on p.dao_dien_id = dd.id_dao_dien
        join phim_the_loai ptl
        on p.id_phim = ptl.id_phim
        join the_loai tl
        on tl.id_the_loai = ptl.id_the_loai WHERE p.id_phim = '$id'";
        $result = mysqli_query($conn,$sql);
        $phim = mysqli_fetch_assoc($result);
    ?>
    <h1>Cap nhat phim</h1>
<div class="container">
    <form action="index.php?page_layout=capnhatphim&id=<?php echo $id?>" method="POST">
        <div class="box">
            <input type="text" name="tenPhim" id="thong-tin" placeholder="Ten Phim" value="<?php echo $phim['ten_phim']?>">
        </div>
        <div class="box">
            <input type="text" name="quocGia" id="thong-tin"placeholder="Quoc Gia" value="<?php echo $phim['quoc_gia']?>">
        </div>

        <!-- <div class="box">
            <input type="text" name="daoDienId" id="thong-tin" placeholder="Dao Dien ID" value="<?php echo $phim['ho_ten']?>">
        </div> -->

        <div class="box">
            <select name="daoDien" id="dao_dien" class="box-1">
                <?php
                    while($row = mysqli_fetch_array($result_daodien)){
                ?>
                    <option value="<?php echo $row['id_dao_dien']; ?>"
                        <?php if($row['id_dao_dien'] == $phim['id_dao_dien']){echo "selected";} ?>>
                        <?php echo $row['ho_ten'] ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>

        <div class="box">
            <select name="theLoai" id="" class="box-1">
                <?php
                    while($row = mysqli_fetch_array($result_theloai)){
                ?>
                    <option value="<?php echo $row['id_the_loai']; ?>"
                        <?php if($row['id_the_loai'] == $phim['id_the_loai']){echo "selected";} ?>>
                        <?php echo $row['ten_the_loai'] ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>

        <div class="box">
            <input type="date" name="ngaySanXuat" id="thong-tin" placeholder="Ngay San Xuat" value="<?php echo $phim['nam_san_xuat']?>">
        </div>
        <div class="box">
            <input type="text" name="doTuoi" id="thong-tin" placeholder="Do Tuoi" value="<?php echo $phim['do_tuoi']?>">
        </div>
        <div class="box">
            <input type="text" name="moTa" id="thong-tin"placeholder="Mo Ta" value="<?php echo $phim['mo_ta']?>">
        </div>
        <div class="box">
            <input type="text" name="duongDan" id="thong-tin"placeholder="Duong Dan" value="<?php echo $phim['duong_dan']?>">
        </div>
        <div class="box-1">
            <input type="file" name="poster">
        </div>
        <div class="box">
            <input type="submit" name="submit" value="Cap Nhat Phim" class="button">
        </div>
    </form>
    <?php
        if(isset($_POST['tenPhim']) && 
           isset($_POST['quocGia']) && 
           isset($_POST['ngaySanXuat']) && 
           isset($_POST['daoDien']) && 
           isset($_POST['theLoai']) && 
           isset($_POST['doTuoi']) &&
           isset($_POST['duongDan']) &&
           isset($_POST['moTa']) )
        {
            $tenPhim = $_POST['tenPhim'];
            $quocGia = $_POST['quocGia'];
            $daoDienId = $_POST['daoDien'];
            $theLoai= $_POST['theLoai'];
            $ngaySanXuat = $_POST['ngaySanXuat'];
            $doTuoi = $_POST['doTuoi'];
            $duongDan = $_POST['duongDan'];
            $moTa = $_POST['moTa'];
            if(!empty($tenPhim) && 
                !empty($quocGia) && 
                !empty($daoDienId) &&
                !empty($theLoai) &&
                !empty($ngaySanXuat) && 
                !empty($doTuoi) &&
                !empty($duongDan) &&
                !empty($moTa)){
                //người dùng nhập đủ thông tin
                
            $sql = "UPDATE `phim` SET
               ten_phim = '$tenPhim', 
               quoc_gia = '$quocGia', 
               dao_dien_id = '$daoDienId', 

               
               nam_san_xuat = '$ngaySanXuat', 
               do_tuoi = '$doTuoi',
               duong_dan='$duongDan', 
               mo_ta = '$moTa'
               WHERE id_phim ='$id'";

                $result = mysqli_query($conn, $sql);

                if($result){

                    $sql_update = "UPDATE `phim_the_loai` SET
                    id_the_loai='$theLoai'
                    WHERE id_phim=$id";
                    $result_update = mysqli_query($conn, $sql_update);
                    echo "<script>
                        window.location.href='index.php?page_layout=phim';
                    </script>";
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