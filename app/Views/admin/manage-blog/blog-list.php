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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Real Estate </a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item active">List </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Blogs List</h4>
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
                                    <a href="<?php echo base_url()?>admin/manage-blog/add-blog" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Blogs</a>
                                </div>
                            </div>
                            <div class="">
                                <table class="table table-responsive table-centered table-bordered w-100 dt-responsive nowrap" id="products-datatable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>S.No.</th>
                                            <th class="all">Blog Title</th>
                                            <th class="all">Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i = 1;
                                    foreach($blog_data as $list){
                                    ?>
                                    <tr>
                                        <td><?=$i++?></td>
                                        <td class="all"> <?= $list['blog_name'] ?> </td>
                                        <td class="all">  <img src="<?php echo base_url()?><?= $list['blog_img'] ?> " height="100px" width="120px"></td>
                                        <td class="d-flex btn_row">
                                            <a type="button" name="ct_id" href="<?php echo base_url()?>admin/manage-blog/blog-edit/<?=$list['blog_id']?>" class="action-icon"> <button class="btn btn-success mb-2">Edit</button></a>
                                            <form action="<?php echo base_url()?>admin/delete-blog-function" method="post">
                                                <input type="hidden" name="blog_id" value="<?=$list['blog_id']?>">
                                                <button class="btn btn-danger" name="blog-del" onclick="return confirm('Are you sure you want to delete this Blog')">Delete</button>
                                            </form>
                                        </td>

                                    </tr>
                                    <?php }?>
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