<?php include('app/Views/admin/include/header.php'); ?>
<?php include('app/Views/admin/include/sidebar.php'); ?>

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<div class="content-page">
    <div class="content">
        <!-- Start Content-->
        <!-- Start Content-->
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Real Esate</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Testimoanials</a></li>
                                <li class="breadcrumb-item active">List </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Testimoanials List</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-5">
                                    <a href="<?php echo base_url()?>admin/manage-testimonial/add-testimonial" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Testimoanials</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-responsive table-bordered table-centered w-100 dt-responsive nowrap" id="products-datatable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>S.No.</th>
                                            <th class="all">Name</th>
                                            <th class="all">Image</th>
                                            <th style="width: 85px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($testimonial_data as $list) {
                                        ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td class="all"> <?= $list['test_name'] ?> </td>
                                                <td class="all"> <img src="<?php echo base_url()?><?= $list['test_img'] ?> " height="100px" width="120px"></td>
                                                <td class="d-flex btn_row">
                                                    <a type="button" name="test-id" href="<?php echo base_url()?>admin/manage-testimonial/edit-testimonial/<?= $list['test_id'] ?>" class="action-icon"> <button class="btn btn-success mb-2">Edit</button></a>
                                                    <form action="<?php echo base_url()?>admin/delete-testimonial-function" method="post">
                                                        <input type="hidden" name="test_id" value="<?= $list['test_id'] ?>">
                                                        <button class="btn btn-danger" name="test-del" onclick="return confirm('Are you sure you want to delete this Testimonial')">Delete</button>
                                                    </form>
                                                </td>

                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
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