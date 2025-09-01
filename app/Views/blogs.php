<?php
include('app/Views/header.php');
?>

<!-- breadcrumb -->
<section class="bread_sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12 p-0">
                <div class="bread_img_box">
                    <div class="overlay_bread">
                        <div class="text">
                            <h2 class="mb-4 bread_name">Our Blogs</h2>
                            <p class="bread_linnks"><a href="index" class="text-white">Home </a> / Blog</p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>


<!-- blogs sec -->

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




<?php
include('app/Views/footer.php');
?>