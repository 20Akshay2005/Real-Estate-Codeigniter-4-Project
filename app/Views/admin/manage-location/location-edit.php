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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Location</a></li>
                                <li class="breadcrumb-item active">Add </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Create Location</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/Editlocation/<?=$location_id?>" method="POST" validate>
                                <input type="hidden" name="location_id" value="<?=$location_id?>">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label"> Location Title</label>
                                        <input type="text" id="title" class="form-control" name="location_name" value="<?=$location_name?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label"> Location Slug</label>
                                        <input type="text" id="slug" class="form-control" name="location_slug"  value="<?=$location_slug?>">
                                    </div>
                                    
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="location-add">Submit</button>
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