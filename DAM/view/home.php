<div class="row mb">
    <div class="boxtrai mr demo">
        <div class="row">
            <div class="banner">
                <!-- Slideshow container -->
                <div class="slideshow-container">

                    <!-- Full-width images with number and caption text -->
                    <div class="mySlides fade">
                        <div class="numbertext">1 / 3</div>
                        <img src="view/images/15.jpg" class="slide-img">
                        <div class="text">Caption Text</div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">2 / 3</div>
                        <img src="view/images/16.jpg" class="slide-img">
                        <div class="text">Caption Two</div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">3 / 3</div>
                        <img src="view/images/17.jpg" class="slide-img">
                        <div class="text">Caption Three</div>
                    </div>

                    <!-- Next and previous buttons -->
                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                    <a class="next" onclick="plusSlides(1)">&#10095;</a>
                </div>
                <br>

                <!-- The dots/circles -->
                <div style="text-align:center">
                    <span class="dot" onclick="currentSlide(1)"></span>
                    <span class="dot" onclick="currentSlide(2)"></span>
                    <span class="dot" onclick="currentSlide(3)"></span>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            $i = 0;
            foreach ($spnew as $sp) {
                extract($sp);
                $hinh = $img_path . $img;
                if (($i == 2) || ($i == 5) || ($i == 8)) {
                    $mr = "";
                } else {
                    $mr = "mr";
                }
                echo '<div class="boxsp ' . $mr . '">
                <div class="row img"><img src="' . $hinh . '" alt=""></div>
                <p>' . $price . '</p>
                <a href="#">' . $name . '</a>
            </div>';
                $i += 1;
            }
            ?>
            <!-- <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp mr">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div>
            <div class="boxsp">
                <div class="row img"><img src="view/images/1.jpg" alt=""></div>
                <p>300 VND</p>
                <a href="#">Điện Thoại</a>
            </div> -->


        </div>
    </div>
    <div class="boxphai">
        <?php include "boxright.php"; ?>


    </div>
</div>