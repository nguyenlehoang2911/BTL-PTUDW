<?php
$sql = "SELECT t.*
        FROM truyen t
        JOIN loai_truyen lt ON t.loai_truyen_id = lt.id_loai_truyen
        WHERE lt.ten_loai_truyen = 'Manhwa'
        ORDER BY t.id_truyen DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="loaitruyen">
    <div class="tenloaitruyen">Manhwa</div>

    <div class="danhsach">
        <?php
        while ($truyen = mysqli_fetch_assoc($result)) {
        ?>
            <div class="truyen">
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
