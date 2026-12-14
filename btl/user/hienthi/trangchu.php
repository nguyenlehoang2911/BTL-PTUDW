<?php
    $sql_loai_truyen = "SELECT * FROM loai_truyen";
    $result_loai_truyen = mysqli_query($conn, $sql_loai_truyen);

    while ($row = mysqli_fetch_array($result_loai_truyen)) {
        $tenLoaiTruyen = $row['ten_loai_truyen'];
        $idLoaiTruyen = $row['id_loai_truyen'];

        $sql_truyen = "SELECT truyen.*,
        tl.ten_the_loai
        FROM truyen
        JOIN the_loai tl ON truyen.the_loai_id = tl.id_the_loai
        WHERE truyen.loai_truyen_id = $idLoaiTruyen
        ORDER BY truyen.id_truyen DESC
        LIMIT 5";

        $result_truyen= mysqli_query($conn, $sql_truyen);
                                // if(mysqli_num_rows($result_truyen) == 0){
                                //     continue;
                                // }

?>
    <div class="loaitruyen">
                <!-- hiển thị tên loại truyện -->
                <div class="tenloaitruyen">
                    <?php echo $row['ten_loai_truyen']; ?>
                </div>

                <div class="danhsach">
                    <?php
                        while($truyen = mysqli_fetch_array($result_truyen)) {
                    ?>
                    <div class="truyen">
                        <a href="user.php?page_layout=chitiettruyen&id=<?php echo $truyen['id_truyen']; ?>" class="link-truyen">
                        <div class="anh">
                            <img class="poster" src="../btl/<?php echo $truyen['poster'] ?>" alt="">
                        </div>
                        <div class="ten">
                            <?php
                                echo $truyen['ten_truyen']
                            ?>
                        </div>
                        </a>
                    </div>
                    <?php
                        }                
                    ?>
                </div>
            </div>
<?php
    }
?>