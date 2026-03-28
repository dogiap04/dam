<div class="row mb">
    <div class="boxtrai mr">
        <div class="row mb">
            <?php
            if (isset($onesp) && is_array($onesp)) {
                extract($onesp);
            ?>

                <div class="boxtitle"><?= $name ?></div>

                <div class="row boxcontent">
                    <?php
                    $hinh = $img_path . $img;
                    echo '<div class="row mb spct"><img src="' . $hinh . '" width="300"></div>';
                    echo $mota;
                    ?>
                </div>
            <?php } ?>
        </div>

        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

        <script>
            $(document).ready(function() {
                // Load bình luận khi trang vừa m
                $("#binhluan").load("view/binhluan/binhluanfrom.php", { idpro: <?= $id ?>});
            });
        </script>

        <div class="row" id="binhluan"></div> -->
        <div class="row">
           <iframe src="view/binhluan/binhluanfrom.php?idpro=<?= $id ?>" frameborder="0" width="100%" height="300px" ></iframe>

        </div>

        <div class="row mb">
            <div class="boxtitle">SẢN PHẨM CÙNG LOẠI</div>
            <div class="row boxcontent">
                <?php
                foreach ($sp_cung_loai as $sp_cung_loai) {
                    extract($sp_cung_loai);
                    $linksp = "index.php?act=sanphamct&idsp=" . $id;
                    echo ' <li><a href="' . $linksp . '">' . $name . '</a></li>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="boxphai">
        <?php include "boxright.php"; ?>
    </div>
</div>