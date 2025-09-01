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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item active">Edit </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Update Blog</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/edit-blog-function" method="POST" enctype="multipart/form-data" validate>
                                <input type="hidden" name="blog_id" value="<?=$blog_id?>">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Blog Title</label>
                                        <input type="text" id="title" class="form-control" name="blog_name"  value="<?=$blog_name?>">
                                    </div>
                                    <div class="mb-3 col-md-6"> 
                                        <label for="slug" class="form-label">Slug</label>
                                        <input type="text" id="slug" class="form-control" name="blog_slug"  value="<?=$blog_slug?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="package_img_prev" class="form-label">Image</label>
                                        <input type="hidden" name="blog_img_hidden" value="<?=$blog_img?>">
                                        <input type="file" class="form-control" name="blog_img" id="package_img_prev" onchange="previewImage(event)" >
                                    </div>
                                    <div class="mb-3 col-md-6 img_div">
                                        <label for="imagePreview" class="form-label">Image Preview</label>
                                        <img id="imagePreview" src="<?php echo base_url()?><?=$blog_img?>" alt="Image Preview" style=" max-width: auto; height: 100px;border:1px solid gray" class="previeww">
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Short Description </label>
                                        <textarea id="mytextarea" class="mb-3" name="blog_short_desc"><?=$blog_short_desc?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Description</label>
                                        <textarea id="mytextarea" class="mb-3" name="blog_desc"><?=$blog_desc?></textarea>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" name="blog_meta_title" value="<?=$blog_meta_title?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Meta Keyword</label>
                                        <input type="text" class="form-control" name="blog_meta_keyword" value="<?=$blog_meta_keyword?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Meta Description</label>
                                        <textarea id="mytextarea" class="mb-3" name="blog_meta_desc"><?=$blog_meta_desc?></textarea>
                                    </div>
                                    
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="blog-add">Submit</button>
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