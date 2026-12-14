
<?php
    $id = $_GET['id'];

    $sql = "SELECT * FROM the_loai WHERE id_the_loai = '$id'";
    $result = mysqli_query($conn, $sql);
    $theloai = mysqli_fetch_assoc($result);

    if(isset($_POST['tentheloai']))
    {
        $tentheloai = $_POST['tentheloai'];

        if(!empty($tentheloai))
        {
            $sql = "UPDATE the_loai 
                    SET ten_the_loai = '$tentheloai'
                    WHERE id_the_loai = '$id'";

            $result = mysqli_query($conn, $sql);

            if($result)
            {
                header("location: admin.php?page_layout=theloai");
                exit();
            }
            else
            {
                echo "Cap nhat the loai that bai";
            }
        }
        else
        {
            echo "<p style='color:red'>Vui long nhap ten the loai</p>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:white;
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
            height: 200px;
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
    </style>
</head>
<body>
<h1>Cập nhật thể loại</h1>

<div class="container">
    <form action="admin.php?page_layout=capnhattheloai&id=<?php echo $id; ?>" method="POST">

        <div class="box">
            <p>Tên thể loại</p>
            <input type="text" name="tentheloai" id="thong-tin" value="<?php echo $theloai['ten_the_loai']; ?>">
        </div>

        <div class="button">
            <button type="submit">Cập nhật</button>
        </div>

    </form>
</div>

</body>
</html>