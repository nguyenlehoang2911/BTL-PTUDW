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
            height: 500px;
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
    </style>
</head>
<body>
    <?php
        $id = $_GET['id_danh_muc'];
        $sql = "SELECT * FROM the_loai WHERE id_the_loai = '$id'";
        $result = mysqli_query($conn,$sql);
        $the_loai = mysqli_fetch_assoc($result);
    ?>
    <h1>Cap nhat phim</h1>
<div class="container">
    <form action="index.php?page_layout=capnhatdanhmuc&id_danh_muc=<?php echo $id?>" method="POST">
        <div class="box">
            <input type="text" name="tenDanhMuc" id="thong-tin" placeholder="Ten Danh Muc" value="<?php echo $the_loai['ten_the_loai']?>">
        </div>
        <div class="button">
            <button>Cập nhật</button>
        </div>
    </form>
    <?php
        if(isset($_POST['tenDanhMuc']) )
        {
            $tenTL = $_POST['tenDanhMuc'];
            if(!empty($tenTL)){
                //người dùng nhập đủ thông tin
                
                $sql = "UPDATE `the_loai` SET
               ten_the_loai = '$tenTL'
               WHERE id_the_loai ='$id'";

                $result = mysqli_query($conn, $sql);

                if($result){

                    header("location: index.php?page_layout=danhmuc");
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