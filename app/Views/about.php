<?php
include('app/Views/header.php')
?>

<!-- breadcrumb -->
<section class="bread_sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12 p-0">
                <div class="bread_img_box">
                    <div class="overlay_bread">
                        <div class="text">
                            <h2 class="mb-4 bread_name">About Us</h2>
                            <p class="bread_linnks"><a href="<?php echo base_url()?>index" class="text-white">Home </a> / About Us</p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- about sec  -->
<section class="abt_secc">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="abt_img_outer">
                        <img src="<?php echo base_url()?>public/web/imgs/abt2.webp" height="550px" width="100%" class="">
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
         </div>
        </div>
    </div>
</section>

<!-- MISSION VSION -->
<section class="mission_sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12 msv">
                <a class="card1" href="#">
                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/mission.png" height="70px" class="mission_img"></span>
                    <h3 class="d-flex justify-content-center">Our Mission</h3>
                    <p class="small small-data" style="font-size:16px">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. </p>
                </a>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 msv">
                <a class="card1" href="#">
                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/eye.png" height="70px" class="mission_img"></span>
                    <h3 class="d-flex justify-content-center">Our Vission</h3>
                    <p class="small small-data" style="font-size:16px">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. </p>
                </a>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 msv">
                <a class="card1" href="#">
                    <span class="d-flex justify-content-center"><img src="<?php echo base_url()?>public/web/imgs/develop.png" height="70px" class="mission_img"></span>
                    <h3 class="d-flex justify-content-center">Our Approach</h3>
                    <p class="small small-data" style="font-size:16px">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. </p>
                    
                </a>
            </div>
        </div>
    </div>
</section>

<!-- testimonials -->
 <section class="testimonials_sec">
    <div class="container">
      <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
              <h1 class="d-flex justify-content-center">Happy <b class="clieent"> Client </b> Says </h1>
              <h1 class="d-flex justify-content-center">About Us</h1>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="owl-carousel owl-theme" id="comment">
                <?php
                    foreach($testimonial_data as $test_list){
                ?>
                  <div class="item">
                      <div class="single-testimonial-item">
                          <div class="testimonial-icon">
                              <i class="fa-solid fa-quote-left"></i>
                          </div>
                          <?=$test_list['test_content']?>
                          <div class="author-wrap">
                              <div class="author-thumb">
                                  <img src="<?php echo base_url()?><?=$test_list['test_img']?>" alt="" height="65px" class="testimonial-img" >
                              </div>
                              <div class="author-desc">
                                  <h5><?=$test_list['test_name']?></h5>
                              </div>
                          </div>

                      </div>
                  </div>
                <?php
                }
                ?>
              </div>
          </div>
      </div>
    </div>
 </section>


<?php
include('app/Views/footer.php');
?>