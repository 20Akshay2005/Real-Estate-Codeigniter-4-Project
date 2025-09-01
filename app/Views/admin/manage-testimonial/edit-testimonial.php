<?php include('app/Views/admin/include/header.php'); ?>
<?php include('app/Views/admin/include/sidebar.php'); ?>
<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<div class="content-page">
    <div class="content">
        <!-- Start Content-->
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Real Estate</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Testimonials</a></li>
                                <li class="breadcrumb-item active">Edit </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Update Testimonials</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/update-testimonial-function" method="POST" enctype="multipart/form-data" >
                                <input type="hidden" name="test_id" value="<?=$test_id?>">
                                <div class="row">
                                    <div class="mb-3 col-md-5">
                                        <label for="title" class="form-label">User Name</label>
                                        <input type="text" id="title" class="form-control" name="test_name"  value="<?=$test_name?>">
                                    </div>
                                    <div class="mb-3 col-md-5">
                                        <label for="state_img_prev" class="form-label">Image</label>
                                        <input type="hidden" name="test_img_hidden" value="<?= $test_img?>">
                                        <input type="file" class="form-control" name="test_img"   id="package_img_prev" onchange="previewImage(event)" >
                                    </div>
                                    <div class="mb-3 col-md-2 img_div">
                                        <label for="imagePreview" class="form-label">Image Preview</label>
                                        <img id="imagePreview" src="<?php echo base_url()?><?=$test_img?>" alt="Image Preview" style=" max-width: auto; height: 100px;border:1px solid gray" class="previeww">
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Testimonial Content</label>
                                        <textarea id="mytextarea" class="mb-3" name="test_content"><?=$test_content?></textarea>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="add-testimonial">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col-->
            </div>
            <!-- end row-->
        </div><!-- container -->

    </div>
    <!-- content -->
    <?php include('app/Views/admin/include/themesetting.php'); ?>
    <?php include('app/Views/admin/include/footer.php'); ?>