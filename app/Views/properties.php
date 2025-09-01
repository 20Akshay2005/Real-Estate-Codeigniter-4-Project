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
                            <h2 class="mb-4 bread_name"><?=$prop_type_name?></h2>
                            <p class="bread_linnks"><a href="index" class="text-white">Property Type </a> / <?=$prop_type_name?></p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>


<!-- prop sec -->

<section class="prop-sec">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <h5 class="smaill-head d-flex justify-content-center">Properties</h5>
            <h2 class="d-flex justify-content-center mb-5"><?=$prop_type_name?></h2>
         </div>
         <?php
            foreach($prop_data as $pr_list){
        ?>
            <div class="col-lg-4 col-md 4 col-sm-12">
                <div class="property_box">
                <a href="<?php echo base_url()?>properties/<?=$pr_list['prop_slug']?>">
                  <div class="property_img_div">
                     <img src="<?php echo base_url()?><?=$pr_list['prop_img']?>" alt="" height="400px" class="w-100">
                     <div class="overlay_prop">
                        <div class="top-left">
                           <span class="prop_tag"><?=$pr_list['prop_type_name']?></span>
                        </div>
                        <div class="bottom-overlay_prop">
                           <div class="bottom-left">
                              <h4 class="text-white"><?=$pr_list['prop_name']?></h4>
                              <h6><?=$pr_list['location_name']?></h6>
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
</section>




<?php
include('app/Views/footer.php');
?>