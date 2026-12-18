<?php
/*
    TRANG CHI TIẾT 1 BỘ TRUYỆN
*/

// Lấy id từ đường dẫn.
// (int) ép về số nguyên: nếu ai đó gõ chữ lạ lên đường dẫn thì nó thành 0, tránh lỗi/bị phá SQL.
// Nếu đường dẫn không có id thì cho id = 0.
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    $id = 0;
}

// Lấy thông tin truyện có id đó.
// Nối thêm bảng the_loai và loai_truyen để lấy TÊN thể loại / TÊN loại truyện
// (trong bảng truyen chỉ lưu số id của chúng).
$sql = "SELECT t.*,
               tl.ten_the_loai,
               lt.ten_loai_truyen
        FROM truyen t
        JOIN the_loai tl ON t.the_loai_id = tl.id_the_loai
        JOIN loai_truyen lt ON t.loai_truyen_id = lt.id_loai_truyen
        WHERE t.id_truyen = $id";

$result = mysqli_query($conn, $sql);

// Nếu câu SQL bị lỗi thì in lỗi ra để dễ sửa
if (!$result) {
    die("Lỗi SQL: " . mysqli_error($conn));
}

// Lấy dòng kết quả (chỉ có tối đa 1 dòng vì id là duy nhất)
$truyen = mysqli_fetch_assoc($result);

// Nếu không tìm thấy truyện thì báo và dừng, không hiển thị gì thêm
if (!$truyen) {
    echo "<p>Không tìm thấy truyện.</p>";
    return; // dừng file này (user.php vẫn vẽ tiếp phần footer)
}
?>

<style>
    /* Khung chung: cột trái 200px cho ảnh, cột phải chiếm phần còn lại */
    .chitiet {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 25px;
        margin: 20px;
        font-family: arial;
    }

    .chitiet .poster {
        width: 200px;
    }

    .chitiet .doctruyen {
        display: block;
        margin-top: 10px;
        padding: 8px;
        text-align: center;
        background-color: orangered;
        color: black;
        font-weight: bold;
        text-decoration: none;
        border-radius: 5px;
    }

    .chitiet h2 {
        margin: 0 0 12px 0;
        color: yellow;
    }

    .chitiet .dong {
        display: grid;
        grid-template-columns: 110px 1fr;
        padding: 5px 0;
        border-bottom: 1px solid #444;
        font-size: 14px;
    }
</style>

<div class="chitiet">

    <div>
        <img class="poster" src="<?php echo $truyen['poster']; ?>" alt="">
        <a class="doctruyen" href="<?php echo $truyen['duong_dan']; ?>" target="_blank">Đọc truyện</a>
    </div>

    <!-- Cột phải: tên truyện, rồi mỗi thông tin 1 dòng gồm nhãn (b) + giá trị (span) -->
    <div>
        <h2><?php echo $truyen['ten_truyen']; ?></h2>

        <div class="dong"><b>Mã truyện</b><span><?php echo $truyen['ma_truyen']; ?></span></div>
        <div class="dong"><b>Tác giả</b><span><?php echo $truyen['tac_gia']; ?></span></div>
        <div class="dong"><b>Độ tuổi</b><span><?php echo $truyen['do_tuoi']; ?>+</span></div>
        <div class="dong"><b>Ngày xuất bản</b><span><?php echo $truyen['ngay_xuat_ban']; ?></span></div>
        <div class="dong"><b>Loại truyện</b><span><?php echo $truyen['ten_loai_truyen']; ?></span></div>
        <div class="dong"><b>Thể loại</b><span><?php echo $truyen['ten_the_loai']; ?></span></div>
        <div class="dong"><b>Nội dung</b><span><?php echo $truyen['noi_dung']; ?></span></div>
    </div>

</div>