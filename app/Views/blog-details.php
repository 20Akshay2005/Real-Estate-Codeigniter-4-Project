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
                            <h4 class="mb-4 bread_name text-center"><?=$blog_name?></h4>
                            <p class="bread_linnks"><a  class="text-white">On <?= date('d M Y', strtotime($created_at)) ?></a> / Real Estate</p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- blogs sec -->
<section class="blog_detail_sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12">
                <div class="proj_outer">
                    <img src="<?php echo base_url()?><?=$blog_img?>" class="w-100 proj_main_img" height="500px">
                </div>
                <div class="blog_detail_box">
                    <h2><?=$blog_name?></h2>
                    <div><?=$blog_desc?></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12">
                <div class="blog-right-bar">
                <div class="recenet_blogs">
                    <h5 class="rec_art">Recenet Articles</h5>
                    <div class="row">
                        <?php
                            foreach($blog_data as $new_blog){
                        ?>
                            <div class="col-12">
                                <div class="row blloog_booxx">
                                    <div class="col-6">
                                        <span><img src="<?php echo base_url()?><?=$new_blog['blog_img']?>" class="w-100 small_blog" height="80px"></span>
                                    </div>
                                    <div class="col-6">
                                        <span><a href="<?php echo base_url()?>blog/<?=$new_blog['blog_slug']?>" class="blog_link"><h6><?=$new_blog['blog_name']?></h6></a></span>
                                    </div>
                                    <div class="col-12">
                                        <p class="admin"><span>Real Estate</span><span><?=$new_blog['created_at']?></span></p>
                                    </div>
                                </div>
                            </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <div class="recenet_blogs">
                    <h4>Popular Tags</h4>
                </div>

                </div>
            </div>
        </div>
    </div>
</section>


<?php
include('app/Views/footer.php');
?>