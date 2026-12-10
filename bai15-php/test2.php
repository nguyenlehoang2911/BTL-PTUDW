<?php
    // kết nối CSDL
    // include "connect.php";

    $id = $_GET['id'];

    // Lấy dữ liệu truyện hiện tại
    $sql = "SELECT * FROM truyen WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $truyen = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật truyện</title>
    <style>
        main{
            width: 60%;
            margin: auto;
        }
        input, select, textarea{
            width: 100%;
            margin-bottom: 10px;
            padding: 6px;
        }
        img{
            margin: 10px 0;
        }
        button{
            padding: 8px 20px;
        }
    </style>
</head>
<body>

<main>
    <h1>Cập nhật truyện</h1>

    <form method="post" enctype="multipart/form-data">

        <label>Mã truyện</label>
        <input type="text" name="ma_truyen" value="<?php echo $truyen['ma_truyen']; ?>">

        <label>Tên truyện</label>
        <input type="text" name="ten_truyen" value="<?php echo $truyen['ten_truyen']; ?>">

        <label>Ngày xuất bản</label>
        <input type="date" name="ngay_xuat_ban" value="<?php echo $truyen['ngay_xuat_ban']; ?>">

        <label>Độ tuổi</label>
        <input type="number" name="do_tuoi" value="<?php echo $truyen['do_tuoi']; ?>">

        <label>Tác giả</label>
        <input type="text" name="tac_gia" value="<?php echo $truyen['tac_gia']; ?>">

        <label>Link truyện</label>
        <input type="text" name="link_truyen" value="<?php echo $truyen['link_truyen']; ?>">

        <label>Poster hiện tại</label><br>
        <img src="<?php echo $truyen['poster']; ?>" width="150"><br>

        <label>Đổi poster</label>
        <input type="file" name="poster">

        <label>Nội dung</label>
        <textarea name="noi_dung"><?php echo $truyen['noi_dung']; ?></textarea>

        <label>Quốc gia</label>
        <select name="quoc_gia_id">
            <?php
                $sqlQG = "SELECT * FROM quoc_gia";
                $rsQG = mysqli_query($conn, $sqlQG);
                while($qg = mysqli_fetch_assoc($rsQG)){
                    $selected = ($truyen['quoc_gia_id'] == $qg['id']) ? "selected" : "";
                    echo "<option value='{$qg['id']}' $selected>{$qg['ten_quoc_gia']}</option>";
                }
            ?>
        </select>

        <label>Loại truyện</label>
        <select name="loai_truyen_id">
            <?php
                $sqlLT = "SELECT * FROM loai_truyen";
                $rsLT = mysqli_query($conn, $sqlLT);
                while($lt = mysqli_fetch_assoc($rsLT)){
                    $selected = ($truyen['loai_truyen_id'] == $lt['id']) ? "selected" : "";
                    echo "<option value='{$lt['id']}' $selected>{$lt['ten_loai_truyen']}</option>";
                }
            ?>
        </select>

        <label>Thể loại</label>
        <select name="the_loai_id">
            <?php
                $sqlTL = "SELECT * FROM the_loai";
                $rsTL = mysqli_query($conn, $sqlTL);
                while($tl = mysqli_fetch_assoc($rsTL)){
                    $selected = ($truyen['the_loai_id'] == $tl['id']) ? "selected" : "";
                    echo "<option value='{$tl['id']}' $selected>{$tl['ten_the_loai']}</option>";
                }
            ?>
        </select>

        <button type="submit" name="btnCapNhat">Cập nhật truyện</button>
    </form>

    <?php
    if (isset($_POST['btnCapNhat'])) {

        $ma_truyen      = $_POST['ma_truyen'];
        $ten_truyen     = $_POST['ten_truyen'];
        $ngay_xuat_ban  = $_POST['ngay_xuat_ban'];
        $do_tuoi        = $_POST['do_tuoi'];
        $tac_gia        = $_POST['tac_gia'];
        $link_truyen    = $_POST['link_truyen'];
        $noi_dung       = $_POST['noi_dung'];
        $quoc_gia_id    = $_POST['quoc_gia_id'];
        $loai_truyen_id = $_POST['loai_truyen_id'];
        $the_loai_id    = $_POST['the_loai_id'];

        // xử lý poster
        if (!empty($_FILES['poster']['name'])) {
            $poster = "uploads/" . basename($_FILES['poster']['name']);
            move_uploaded_file($_FILES['poster']['tmp_name'], $poster);

            $sql = "UPDATE truyen SET
                ma_truyen='$ma_truyen',
                ten_truyen='$ten_truyen',
                ngay_xuat_ban='$ngay_xuat_ban',
                do_tuoi='$do_tuoi',
                tac_gia='$tac_gia',
                link_truyen='$link_truyen',
                poster='$poster',
                noi_dung='$noi_dung',
                quoc_gia_id='$quoc_gia_id',
                loai_truyen_id='$loai_truyen_id',
                the_loai_id='$the_loai_id'
                WHERE id='$id'";
        } else {
            $sql = "UPDATE truyen SET
                ma_truyen='$ma_truyen',
                ten_truyen='$ten_truyen',
                ngay_xuat_ban='$ngay_xuat_ban',
                do_tuoi='$do_tuoi',
                tac_gia='$tac_gia',
                link_truyen='$link_truyen',
                noi_dung='$noi_dung',
                quoc_gia_id='$quoc_gia_id',
                loai_truyen_id='$loai_truyen_id',
                the_loai_id='$the_loai_id'
                WHERE id='$id'";
        }

        mysqli_query($conn, $sql);
        echo "<script>window.location.href='index.php?page_layout=truyen'</script>";
    }
    ?>
</main>

</body>
</html>
