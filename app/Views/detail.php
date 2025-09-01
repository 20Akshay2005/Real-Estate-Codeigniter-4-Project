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
                            <h2 class="mb-4 bread_name"><?=$prop_name?></h2>
                            <p class="bread_linnks"><a href="index" class="text-white">Home </a> / <?=$prop_name?></p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- details sec -->
<section class="detail_sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12">
                
                <div class="proj_outer">
                    <img src="<?php echo base_url()?><?=$prop_data['prop_img']?>" class="w-100 proj_main_img" height="500px">
                </div>
                <div class="ppprop_info   info_mob">
                    <h4 class="mb-3"><?=$prop_data['prop_name']?></h4>
                    <ul>
                        <li class="prop_maxx"><i class="fa-solid fa-location-dot"></i> <?=$prop_data['location_name']?></li>
                        <li class="prop_maxx"><i class="fa-solid fa-building"></i>  Type : <?=$prop_data['prop_type_name']?></li>
                        <li class="prop_maxx"><i class="fa-solid fa-signal"></i> Status : <?=$prop_data['prop_status_name']?></li>
                        <li class="prop_maxx"><i class="fa-solid fa-tag"></i> <?=$prop_data['prop_price']?></li>
                        <li class="prop_maxx"><i class="fa-solid fa-expand"></i> Size: <?=$prop_data['prop_area']?></li>
                    </ul>
                </div>
                <div class="proj_overview">
                    <h3 class="projj_name">Overview</h3>
                    <p class="rrea"><b>RERA : </b> <?=$prop_data['prop_rera']?></p>
                    <p class="proj_detail">
                    <?=$prop_data['prop_desc']?>
                    </p>
                </div>
                <div class="prof_amenities">
                    <h3 class="projj_name">Features & Amenities</h3>
                    <div class="row">
                            <?php
                            $amen_array = (json_decode($prop_data['prop_amenities']));
                            foreach($prop_spec_data as $amen){
                                if(in_array($amen['prop_specification_id'],$amen_array)){
                           ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                                <div class="amen_boox">
                                    <span><img src="<?php echo base_url()?><?=$amen['prop_specification_img']?>" alt="" height="50px"></span>
                                    <span ><?=$amen['prop_specification_name']?></span>
                                </div>
                            </div>
                        <?php
                           }}
                        ?>
                    </div>
                </div>
                <div class="proj_price_list">
                    <h3 class="projj_name">Price List</h3>
                    <?=$prop_data['prop_price_list']?>
                </div>
                <div class="floor_plaan">
                    <h3 class="projj_name">Floors Plan</h3>
                    <div class="row">
                        <?php
                            foreach($floor_data as $flor_list){
                        ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                            <div class="fp_boxx">
                                <a data-fancybox="gallery-images" href="<?php echo base_url()?><?=$flor_list['floor_plan_img']?>">
                                    <img src="<?php echo base_url()?><?=$flor_list['floor_plan_img']?>" class="w-100 proj_img" height="300px">
                                    <h4 class="aprt_name d-flex justify-content-center"><?=$flor_list['floor_plan_name']?></h4>
                                </a>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <div class="floor_plaan">
                    <h3 class="projj_name">Project's Gallery </h3>
                    <div class="row">
                        <?php
                            foreach($gallery_data as $gallery_list){
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-6">
                            <div class="gl_boxx">
                                <a data-fancybox="gallery-images" href="<?php echo base_url()?><?=$gallery_list['property_gallery']?>">
                                    <img src="<?php echo base_url()?><?=$gallery_list['property_gallery']?>" class="w-100 proj_img" height="300px">
                                </a>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <div class="location_boox">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                                <h3 class="projj_name">Location Advantages</h3>
                                <?=$prop_data['prop_location_advantage']?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h3 class="projj_name">Key Highlights </h3>
                            <?=$prop_data['prop_key_feature']?>
                        </div>
                    </div>
                </div>
                <div class="loc_master">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h3 class="projj_name">Location Map</h3>
                                <a data-fancybox="gallery-images" href="<?php echo base_url()?><?=$prop_data['prop_map']?>">
                                    <img src="<?php echo base_url()?><?=$prop_data['prop_map']?>" class="w-100 proj_img master_location">
                                </a>
                            </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                             <h3 class="projj_name">Matser Plan</h3>
                                <a data-fancybox="gallery-images" href="<?php echo base_url()?><?=$prop_data['prop_sitplan']?>">
                                    <img src="<?php echo base_url()?><?=$prop_data['prop_sitplan']?>" class="w-100 proj_img master_location">
                                </a>
                         </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12">
                <div class="right_bar">
                    <div class="ppprop_info info_desktop">
                        <h4 class="mb-3"><?=$prop_data['prop_name']?></h4>
                        <ul>
                            <li class="prop_maxx"><i class="fa-solid fa-location-dot"></i> <?=$prop_data['location_name']?></li>
                            <li class="prop_maxx"><i class="fa-solid fa-building"></i>  Type : <?=$prop_data['prop_type_name']?></li>
                            <li class="prop_maxx"><i class="fa-solid fa-signal"></i> Status : <?=$prop_data['prop_status_name']?></li>
                            <li class="prop_maxx"><i class="fa-solid fa-tag"></i> <?=$prop_data['prop_price']?></li>
                            <li class="prop_maxx"><i class="fa-solid fa-expand"></i> Size: <?=$prop_data['prop_area']?></li>
                        </ul>
                    </div>
                    <div class="prop_form">
                        <h4 class="enq">Enquire Now</h4>
                    <form action="#">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input"  placeholder="Enter your Name ">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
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
                                    <textarea type="text" class="contact_input" rows="3" cols="7"  placeholder="Enter your Message"></textarea>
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
    </div>
</section>












<?php
include('app/Views/footer.php');
?>