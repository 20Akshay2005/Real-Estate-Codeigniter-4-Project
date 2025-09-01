<?php
include('app/Views/header.php');
?>
<!-- hero section -->
<section class="hero-sec">
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 p-0 position-relative">
            <video autoplay muted loop width="100%" height="100%">
               <source src="<?php echo base_url()?>public/web/imgs/banner2.mp4" type="video/mp4">
               Your browser does not support the video tag.
            </video>
            <div class="overlay">
               <div class="overlay-text">
                  <h5>Welcome to Lorem Ipsum</h5>
                  <h1 class="banner-head">Where real estate</h1>
                  <h1 class="banner-head">dreams become</h1>
                  <h1 class="banner-head2">Reality</h1>
                  <div class="serach-bar">
                     <form action="<?php echo base_url()?>search" method="post" class="row">
                        <div class="col-lg-8 col-md-8 col-sm-12 p-0 obj_center">
                           <input type="text" placeholder="Enter Property" class="search_input " name="property_search">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 p-0 obj_center">
                           <button type="submit" name="serach-btn" class="search_btn d-flex justify-content-center ">Search Property</button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- about section -->
<section class="abt-sec">
   <div class="container">
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-12">
            <img src="<?php echo base_url()?>public/web/imgs/abt-image.jpg" alt="" class="abt_big_img">
            <div class="home-box">
               <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/ab3.jpg" alt="" height="180px" class="abt_small_img"></span>
               <!-- <h5 class="d-flex justify-content-center text-white ">1000+</h5>
                  <p class="d-flex justify-content-center text-white  ">Property sold</p> -->
            </div>
         </div>
         <div class="col-lg-6 col-md-6 col-sm-12">
            <p class="who-head">Who Are We</p>
            <h4>Real Estate Company in Gurgaon</h4>
            <p>
               Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
            </p>
            <p>
               Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
            </p>
            <button class="call-btn">Read More</button>
         </div>
      </div>
   </div>
</section>
<!-- properties section -->
<section class="prop-sec">
   <div class="container">
      <div class="row prop_head_row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <h4 class="d-flex justify-content-center">PROPERTIES</h4>
            <h2 class="d-flex justify-content-center">Trending Projects</h2>
         </div>
      </div>
   <div class="row">
      <div class="owl-carousel owl-theme" id="prop-slide">
         <?php
            foreach($property_data as $prop_list){
         ?>
         <div class="item">
            <div class="property_box">
               <a href="<?php echo base_url()?>properties/<?=$prop_list['prop_slug']?>">
                  <div class="property_img_div">
                     <img src="<?php echo base_url()?><?=$prop_list['prop_img']?>" alt="" height="400px" class="w-100">
                     <div class="overlay_prop">
                        <div class="top-left">
                           <span class="prop_tag"><?=$prop_list['prop_type_name']?></span>
                        </div>
                        <div class="bottom-overlay_prop">
                           <div class="bottom-left">
                              <h4 class="text-white"><?=$prop_list['prop_name']?></h4>
                              <h6><?=$prop_list['location_name']?></h6>
                           </div>
                        </div>
                     </div>
                  </div>
               </a>
            </div>
         </div>
         <?php
            }
         ?>
      </div>
   </div>
   </div>
</section>
<!-- why choose us  -->
<section class="among-sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="choose-img-box">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 col-sm-9 p-0">
                            <img src="<?php echo base_url()?>public/web/imgs/why_choose_img.jpg" alt="" height="100%" class="w-100 why_img">
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 p-0">
                            <div class="iconss-boxx icccon_boredder">
                                <div class="icon-1-div d-flex justify-content-center">
                                    <img src="<?php echo base_url()?>public/web/imgs/client-icon.png" alt="" height="50px" class="among-icon mb-3">
                                </div>
                                <h3 class="icon-info d-flex justify-content-center" data-count="10000">0+</h3>
                                <h5 class="icon-info2 d-flex justify-content-center">Satisfied Clients</h5>
                            </div>
                            <div class="iconss-boxx icccon_boredder">
                                <div class="icon-1-div d-flex justify-content-center">
                                    <img src="<?php echo base_url()?>public/web/imgs/project-icon.png" alt="" height="50px" class="among-icon mb-3">
                                </div>
                                <h3 class="icon-info d-flex justify-content-center" data-count="300">0+</h3>
                                <h5 class="icon-info2 d-flex justify-content-center">Property Sold</h5>
                            </div>
                            <div class="iconss-boxx">
                                <div class="icon-1-div d-flex justify-content-center">
                                    <img src="<?php echo base_url()?>public/web/imgs/developer-icon.png" alt="" height="50px" class="among-icon mb-3">
                                </div>
                                <h3 class="icon-info d-flex justify-content-center" data-count="10">0+</h3>
                                <h5 class="icon-info2 d-flex justify-content-center">Years Of Experience</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 p-0"  >
                <div class="among-content-box d-flex align-items-center">
                    <div>
                        <h5 class="amomg-all mb-4">Among The All</h5>
                        <h1><b>Choose Your Favorite Property</b></h1>
                        <p class="mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nihil debitis, recusandae repellendus voluptate atque iusto nemo. Eum delectus consectetur et nobis, maxime esse debitis sunt, deleniti inventore iure, quaerat enim.</p>

                        <div class="tour-icons d-flex row justify-content-center">
                            <div class=" col-lg-4 col-md-4 col-sm-4 col-4 icccon_row">
                                 <div class="tour-box1 w-100">
                                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/house-icon.png" height="50px" alt="" class="tour-icon mb-3"></span>
                                    <h5>Residential</h5>
                                 </div>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-4 col-4 icccon_row_mid">
                                 <div class="tour-box2 w-100">
                                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/commercial_icon.png" height="50px" alt="" class="tour-icon mb-3"></span>
                                    <h5>Commercial</h5>
                                 </div>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-4 col-4 icccon_row">
                                 <div class="tour-box3 w-100">
                                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/plot.png" height="50px" alt="" class="tour-icon mb-3"></span>
                                    <h5>Plots</h5>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- blog sec -->
<section class="blog-sec">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <h5 class="smaill-head d-flex justify-content-center">Blogs</h5>
            <h2 class="d-flex justify-content-center mb-5">Trending Blogs</h2>
         </div>
         <?php
            foreach($blog_data as $blog_list){
         ?>
         <div class="col-lg-4 col-md-4 col-sm-12 col-12 blog_col">
            <div class="blooging_box">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="bloogging_img_ouuter">
                        <img src="<?php echo base_url()?><?=$blog_list['blog_img']?>" alt="" class="bloooging_immg w-100">
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="blloogign_inffo_BOX">
                        <h4 class="bllooging_name"><a href="<?php echo base_url()?>blog/<?=$blog_list['blog_slug']?>" class="bblogging_link"><?=$blog_list['blog_name']?></a></h4>
                        <?=$blog_list['blog_short_desc']?>
                        <span><a class="call-btn" href="<?php echo base_url()?>blog/<?=$blog_list['blog_slug']?>">Read More</a></span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <?php
            }
         ?>
      </div>
   </div>
</section>
<!-- contact sectin -->
<section class="contact-sec">
   <div class="container conatxt_container">
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-12">
            <h3 class="mb-5">Contact Us</h3>
            <div class="liink_box">
                <span class="phone_box"><i class="fa-solid fa-phone"></i></span>
                <span><a href="+919999999999" >+91 99999 99999</a></span>
            </div>
            <div class="liink_box">
                <span class="phone_box"><i class="fa-solid fa-envelope"></i></span>
                <span><a href="" >info@gmail.com</a></span>
            </div>
            <div class="liink_box">
                <span class="phone_box"><i class="fa-solid fa-location-dot"></i></span>
                <span><a href="" >lorem ipsuim is simply a dummy text of ptinting industry</a></span>
            </div>
         </div>
         <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="formm-box">
                    <form action="#">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input"  placeholder="Enter your Name ">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input" placeholder="Enter your Phone Number">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input" placeholder="Enter your Email Address">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md- col-sm-12">
                                <div class="form-group">
                                    <textarea type="text" class="contact_input" rows="5" cols="7"  placeholder="Enter your Message"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md- col-sm-12">
                                <button class="submit_btnn">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
         </div>
      </div>
   </div>
</section>
<!-- Developrers sec -->
<section class="dev_sec">
    <div class="container">
        <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <h2 class="mb-5 d-flex justify-content-center">The Developers We Represent</h2>
         </div>
            <div class="col-lg-12 col-md-12 .col-sm-12">
                <div class="custom-marquee">
                    <div class="marquee-content">
                     <?php
                        foreach($builder_data as $builder_list){
                     ?>
                        <div class="part">
                              <div class="part-img-box">
                                 <a href="<?php echo base_url()?>builders/<?=$builder_list['builder_slug']?>">
                                    <span><img src="<?php echo base_url()?>public/<?=$builder_list['builder_img']?>" class="partimg" height="80px" width="150px"></span>
                                 </a>
                              </div>
                        </div>
                     <?php
                        }
                     ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php
include('app/Views/footer.php');
?>