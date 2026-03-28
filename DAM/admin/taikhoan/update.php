<?php
if(is_array($tk)){
  extract($tk);
}
?>

<div class="row2">
         <div class="row2 font_title">
          <h1>CẬP NHẬT TÀI KHOẢN</h1>
         </div>
         <div class="row2 form_content ">
          <form action="index.php?act=updatetk" method="POST">
           <div class="row2 mb10 form_content_container">
           <div class="row2 mb10">
            <label>ID</label> <br>
            <input type="text" name="id" value="<?= $id ?>" placeholder="" readonly>
           </div>

           <div class="row2 mb10">
            <label>Tên đăng nhập </label> <br>
            <input type="text" name="user" value="<?= $user ?>" placeholder="" readonly>
           </div>

           <div class="row2 mb10">
            <label>Mật khẩu </label> <br>
            <input type="text" name="pass" value="<?= $pass ?>" placeholder="" required>
           </div>

           <div class="row2 mb10">
            <label>Email </label> <br>
            <input type="text" name="email" value="<?= $email ?>" placeholder="" required>
           </div>

           <div class="row2 mb10">
            <label>Địa chỉ</label> <br>
            <input type="text" name="address" value="<?= $address ?>" placeholder="">
           </div>

           <div class="row2 mb10">
            <label>Số điện thoại</label> <br>
            <input type="text" name="tel" value="<?= $tel ?>" placeholder="">
           </div>

           <div class="row2 mb10">
            <label>Vai trò</label> <br>
            <select name="role" id="">
              <option <?php if($role == 0) echo "selected" ?> value="0">Khách hàng</option>
              <option <?php if($role == 1) echo "selected" ?> value="1">Quản trị</option>
            </select>
           </div>

           <div class="row mb10 ">
         <input class="mr20" type="submit" name="update" value="Cập nhật">
         <input  class="mr20" type="reset" value="NHẬP LẠI">
           </div>
          </form>
         </div>
        </div>
        </div>