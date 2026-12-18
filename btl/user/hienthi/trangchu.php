<?php
/*
    TRANG CHỦ
    Hiển thị TẤT CẢ truyện trong 1 danh sách chung.
*/

// Lấy tất cả truyện trong bảng truyen
// (ORDER BY id_truyen DESC = id lớn trước = truyện mới thêm hiện trước)
$sql = "SELECT * FROM truyen ORDER BY id_truyen DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="loaitruyen">
    <div class="tenloaitruyen">Tất cả truyện</div>

    <div class="danhsach">
        <?php
        // Mỗi lần lặp lấy ra 1 truyện, hết truyện thì dừng
        while ($truyen = mysqli_fetch_assoc($result)) {
        ?>
            <div class="truyen">
                <!-- Bấm vào truyện -> sang trang chi tiết, gửi kèm id truyện trên đường dẫn -->
                <a href="user.php?page_layout=chitiettruyen&id=<?php echo $truyen['id_truyen']; ?>" class="link-truyen">
                    <div class="anh">
                        <img class="poster" src="<?php echo $truyen['poster']; ?>" alt="">
                    </div>
                    <div class="ten">
                        <?php echo $truyen['ten_truyen']; ?>
                    </div>
                </a>
            </div>
        <?php
        }
        ?>
    </div>
</div>