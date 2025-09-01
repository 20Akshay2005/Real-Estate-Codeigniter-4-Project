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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property</a></li>
                                <li class="breadcrumb-item active">List </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Property List</h4>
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
                                    <a href="<?php echo base_url()?>admin/manage-property/add-property" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Property</a>
                                </div>
                            </div>
                            <div class="">
                                <table class="table table-responsive table-centered table-bordered w-100 dt-responsive nowrap" id="products-datatable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>S.No.</th>
                                            <th class="all">Property Name</th>
                                            <th class="all">Property Type</th>
                                            <th class="all">Image</th>
                                            <th class="all">Status</th>
                                            <th class="all">Floor Plan</th>
                                            <th class="all">Gallery</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i = 1;
                                    foreach($property_data as $list){
                                    ?>
                                    <tr>
                                        <td><?=$i++?></td>
                                        <td class="all"> <?= $list['prop_name'] ?> </td>
                                        <td class="all"> <?= $list['prop_type_name'] ?> </td>
                                        <td class="all"> 
                                             <img src="<?php echo base_url()?><?= $list['prop_img'] ?> " height="100px" width="120px">
                                        </td>
                                        <td class="all">
                                            <?php
                                                if($list['prop_active_status'] == 1){
                                                    echo '<span class="bg_active_status"><i class="fa-solid fa-wifi"></i></span> 
                                             <span class="bg_active_status">Active</span>';
                                                } elseif($list['prop_active_status'] == 0){
                                                    echo ' 
                                             <span class="bg_off_status">Not Active</span>';
                                                }
                                            ?>
                                             
                                         </td>
                                        <td class="all">
                                        <a type="button" name="pf_id" href="<?php echo base_url()?>admin/manage-property/property-floor/<?=$list['prop_id']?>" class="action-icon"> <button class="btn btn-warning mb-2">Floor</button></a>    
                                        </td>
                                        <td class="all">
                                        <a type="button" name="pg_id" href="<?php echo base_url()?>admin/manage-property/gallery/<?=$list['prop_id']?>" class="action-icon"> <button class="btn btn-primary mb-2">Gallery</button></a>    
                                        </td>
                                        <td class="d-flex btn_row">
                                            <a type="button" name="pr_id" href="<?php echo base_url()?>admin/manage-property/property-edit/<?=$list['prop_id']?>" class="action-icon"> <button class="btn btn-success mb-2">Edit</button></a>
                                            <form action="<?php echo base_url()?>admin/delete-property-function" method="post">
                                                <input type="hidden" name="prop_id" value="<?=$list['prop_id']?>">
                                                <button class="btn btn-danger" name="prop-del" onclick="return confirm('Are you sure you want to delete this Property')">Delete</button>
                                            </form>

                                            <form action="<?php echo base_url()?>admin/property-active-status-function" method="post">
                                                <input type="hidden" name="prop_id" value="<?=$list['prop_id']?>">
                                                <button class="btn btn-warning" name="<?php
                                                    if($list['prop_active_status'] == 1){
                                                        echo "prop-status-off";
                                                    } elseif($list['prop_active_status'] == 0){
                                                        echo "prop-status-on";
                                                    }
                                                    
                                                ?>" onclick="return confirm('Are you sure you want to Change Status of this prop')"><i class="fa-solid fa-wifi"></i> Status Update</button>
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