
    <div class="loaitruyen">

        <div class="tenloaitruyen">
            Kết quả tìm kiếm: "<?php echo $_GET['keyword'] ?>"
        </div>

        <?php
            $key = $_GET['keyword'];
            $sql = "SELECT truyen.*,
            ten_the_loai
             
            FROM truyen
            join the_loai      on truyen.the_loai_id = the_loai.id_the_loai
            join loai_truyen   on truyen.loai_truyen_id = loai_truyen.id_loai_truyen
            WHERE ten_truyen       LIKE '%$key%'
            OR    ma_truyen        LIKE '%$key%'
            OR    ten_the_loai     LIKE '%$key%'";
            $result = mysqli_query($conn, $sql);
        ?>

        <div class="danhsach">
            <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($i4 = mysqli_fetch_array($result)) {
            ?>
                <div class="truyen">
                    <a href="user.php?page_layout=chitiettruyen&id=<?php echo $i4['id_truyen']; ?>" class="link-truyen">
                        <div class="anh">
                            <img class="poster" src="<?php echo $i4['poster']; ?>" alt="">
                        </div>
                        <div class="ten">
                            <?= $i4['ten_truyen']; ?>
                        </div>
                    </a>
                </div>
            <?php
                    }
                } else {
                    echo '<p style="color:white;">Không tìm thấy truyện</p>';
                }
            ?>
        </div>

    </div>

