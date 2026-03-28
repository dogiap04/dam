<?php
session_start();
include "../../model/pdo.php";
include "../../model/binhluan.php";

// Lấy id sản phẩm an toàn
$idpro = isset($_REQUEST['idpro']) ? intval($_REQUEST['idpro']) : 0;

$dsbl = loadall_binhluan($idpro);
?>
<style>
    body {
        margin: 0;
    }

    * {
        font-size: 1.4vw;
        color: #333;
    }

    .binhluan table {
        width: 90%;
        margin-left: 5%;
    }

    .binhluan table td:nth-child(1) {
        width: 50%;
    }

    .binhluan table td:nth-child(2) {
        width: 20%;
    }

    .binhluan table td:nth-child(3) {
        width: 30%;
    }

    .boxtitle {
        border: 1px solid #ccc;
        background-color: #ddd;
        padding: 8px;

    }

    .boxcontent2 {
        border-left: 1px solid #ccc;
        border-right: 1px solid #ccc;
        padding: 10px 0;
    }
</style>
<div class="row mb">
    <div class="boxtitle">BÌNH LUẬN</div>

    <div class="boxcontent2 binhluan">
        <table>
            <?php
            foreach ($dsbl as $bl) {
                extract($bl);
                echo '<tr>
                    <td>' . $noidung . '</td>
                    <td>' . $iduser . '</td>
                    <td>' . $ngaybinhluan . '</td>
                    </tr>';
            }
            ?>

        </table>

    </div>

    <div class="boxfooter binhluanfrom">
        <form action="<?= $_SERVER['PHP_SELF']; ?>" method="post">
            <input type="hidden" name="idpro" value="<?= $idpro ?>">

            <input type="text" name="noidung" placeholder="Nhập bình luận..." required>

            <input type="submit" name="guibinhluan" value="Gửi bình luận">
        </form>
    </div>

    <?php
    if (isset($_POST['guibinhluan']) && ($_POST['guibinhluan'])) {
        $noidung = $_POST['noidung'];

        if (!isset($_SESSION['user'])) {
            echo "Bạn chưa đăng nhập";
            return;
        }

        $iduser = $_SESSION['user']['id'];
        $idpro = $_POST['idpro'];
        $ngaybinhluan = date('Y-m-d H:i:s');

        insert_binhluan($noidung, $iduser, $idpro, $ngaybinhluan);
        header("Location:" . $_SERVER['HTTP_REFERER']);
    }

    ?>
</div>