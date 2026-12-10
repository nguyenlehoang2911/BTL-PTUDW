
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
        }
        .container{
            height: 400px;
        }
        form{
            width: 500px;
            height: 150px;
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
<h1>Cap nhat The Loai</h1>

<div class="container">
    <form action="admin.php?page_layout=capnhattheloai&id=<?php echo $id; ?>" method="POST">

        <div class="box">
            <input type="text" 
                   name="tentheloai" 
                   id="thong-tin" 
                   placeholder="Ten the loai"
                   value="<?php echo $theloai['ten_the_loai']; ?>">
        </div>

        <div class="button">
            <button type="submit">Cap nhat</button>
        </div>

    </form>
</div>

</body>
</html>