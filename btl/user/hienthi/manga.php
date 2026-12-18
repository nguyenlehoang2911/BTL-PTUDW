<?php
// - Điều kiện nối: cột loai_truyen_id của truyen == cột id_loai_truyen của loai_truyen
// - WHERE lọc ra đúng loại 'Manga'
// - ORDER BY ... DESC: truyện mới thêm (id lớn) hiện lên trước
$sql = "SELECT t.*
        FROM truyen t
        JOIN loai_truyen lt ON t.loai_truyen_id = lt.id_loai_truyen
        WHERE lt.ten_loai_truyen = 'Manga'
        ORDER BY t.id_truyen DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="loaitruyen">
    <div class="tenloaitruyen">Manga</div>

    <div class="danhsach">
        <?php
        // Mỗi lần lặp lấy ra 1 dòng (1 truyện) từ $result, hết dòng thì dừng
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
