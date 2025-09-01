<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<section class="footer-sec">
    <div class="container foot_container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                <span class="d-flex justify-content-center mb-4">
                    <img src="<?php echo base_url()?>public/web/imgs/logo-new.png" alt=""  height="100px" width="auto">
                </span>
                <span class="d-flex justify-content-center">
                    <ul class="social_list">
                        <li>
                            <a href="#" class="social_links">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social_links">
                            <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social_links">
                            <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social_links">
                            <i class="fa-brands fa-youtube"></i>
                            </a>
                        </li>
                    </ul>
                </span>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                <h5 class="foot_head ">Property Types</h5>
                <ul class="foot_list">
                <?php
                     foreach($prop_type_data as $type_list){
                ?>
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>properties/<?=$type_list['prop_type_slug']?>" class="foot-link"><?=$type_list['prop_type_name']?></a>
                    </li>
                <?php
                    }
                ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                <h5 class="foot_head ">Quick Links </h5>
                <ul class="foot_list">
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>about" class="foot-link">About Us</a>
                    </li>
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>blogs" class="foot-link">Blogs</a>
                    </li>
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>contact" class="foot-link">Contact Us</a>
                    </li>
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>" class="foot-link">Privacy Policy</a>
                    </li>
                    <li class="foot_item">
                        <a href="<?php echo base_url()?>" class="foot-link">Terms & Conditions</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                <h5 class="foot_head ">Reach Us</h5>
                <ul class="foot_list">
                    <li class="foot_item">
                        <span class="foot-link"><span class="footer_iconss"><i class="fa-solid fa-location-dot"></i></span> lorem ipsuim is simply a dummy text of ptinting industry</span>
                    </li>
                    <li class="foot_item">
                        <a href="#" class="foot-link"><span class="footer_iconss"><i class="fa-solid fa-phone"></i></span>+91 99999-99999</a>
                    </li>
                    <li class="foot_item">
                        <a href="#" class="foot-link"><span class="footer_iconss"><i class="fa-solid fa-envelope"></i></span> info@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- <div class="row up_linee"> -->
            <!-- <div class="col-lg-12 col-md-12 col-sm-12"> -->
                <!-- <p class="d-flex justify-content-center text-white">All Rights reserved by Real Estate . Designed & Developed by <a href="#" style="color:red;text-decoration:none;margin:0px 10px">WEB BRO Technologies</a></p> -->
            <!-- </div> -->
        <!-- </div> -->
    </div>
</section>



<!-- bootstrap cdn -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.bundle.min.js" integrity="sha512-sH8JPhKJUeA9PWk3eOcOl8U+lfZTgtBXD41q6cO/slwxGHCxKcW45K4oPCUhHG7NMB4mbKEddVmPuTXtpbCbFA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- owl carousel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<!-- fancy box -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<!-- link js  -->
 <script src="<?php echo base_url()?>public/web/js/script.js"></script>
</body>
</html>