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
        .nhom{
            width:90%;
            margin:auto;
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
    <h1>Thêm thể loại</h1>
<div class="container">
    <form action="index.php?page_layout=themtheloai" method="POST">
        <p>Tên thể loại</p>
        <div class="box">
            <input type="text" name="tentheloai" id="thong-tin" placeholder="Ten the loai">
        </div>
        
        <div class="button">
            <button>Thêm</button>
        </div>
    </form>
    <?php
        if(isset($_POST['tentheloai']))
        {
            $tentheloai = $_POST['tentheloai'];
            
            if(!empty($tentheloai)){
            $sql = "INSERT INTO `the_loai`( `ten_the_loai`) 
            VALUES ('$tentheloai')";
            
                $result = mysqli_query($conn, $sql);

                if($result){
                    echo '<script>
                        window.location.href="index.php?page_layout=theloai";
                    </script>';

                    exit;
                }else{
                    echo "Them the loai that bai";
                }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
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
