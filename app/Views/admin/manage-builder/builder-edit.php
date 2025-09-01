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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Builders</a></li>
                                <li class="breadcrumb-item active">Add </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Create Builders</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/update-builder-function/<?=$builder_id?>" method="POST" enctype="multipart/form-data" validate>
                                <input type="hidden" name="builder_id"  value="<?=$builder_id?>">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" id="title" class="form-control" name="builder_name" value="<?=$builder_name?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Slug</label>
                                        <input type="text" id="slug" class="form-control" name="builder_slug"  value="<?=$builder_slug?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="package_img_prev" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="builder_img" id="package_img_prev" onchange="previewImage(event)" >
                                        <input type="hidden" name="builder_img_hidden"  value="<?=$builder_img?>">
                                    </div>
                                    <div class="mb-3 col-md-6 img_div">
                                        <label for="imagePreview" class="form-label">Image Preview</label>
                                        <img id="imagePreview" src="<?php echo base_url() ?><?=$builder_img?>" alt="Image Preview" style=" max-width: auto; height: 100px;border:1px solid gray" class="previeww">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" name="builder_meta_title" value="<?=$builder_meta_title?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Meta Description</label>
                                        <input type="text" class="form-control" name="builder_meta_desc" value="<?=$builder_meta_desc?>">
                                    </div>
                                    
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="builder-edit">Submit</button>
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