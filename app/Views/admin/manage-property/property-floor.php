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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property Floor</a></li>
                                <li class="breadcrumb-item active">Add </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Add Floor</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/add-property-floor-function" method="POST" enctype="multipart/form-data" >
                                <input type="hidden" name="prop_id" value="<?=$prop_id?>">
                                <div class="row">
                                    <div id="floor-container" class="mb-3 ">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Floor Image</label>
                                                <input type="file" class="form-control" name="property_floor_img[]" required>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">Floor Name</label>
                                                <input type="Text" class="form-control" name="property_floor_name[]" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="floor-add-btn btn btn-success">Add More</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="floor_add">Submit</button>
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
    </div>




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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property Floor Plan</a></li>
                                <li class="breadcrumb-item active">List </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Floor List</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                            </div>
                            <div class="">
                                <table class="table table-responsive table-centered table-bordered w-100 dt-responsive nowrap" id="products-datatable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>S.No.</th>
                                            <th class="all">Property Name</th>
                                            <th class="all">Image</th>
                                            <th class="all">Floor Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i = 1;
                                    foreach($floor_data as $list){
                                    ?>
                                    <tr>
                                        <td><?=$i++?></td>
                                        <td class="all"> <?= $list['prop_name'] ?> </td>
                                        <td class="all"> 
                                             <img src="<?php echo base_url()?><?= $list['floor_plan_img'] ?> " height="100px" width="120px">
                                        </td>
                                        <td class="all"> <?= $list['floor_plan_name'] ?> </td>
                                        <td class="d-flex">
                                            <form action="<?php echo base_url()?>admin/delete-property-floor" method="post">
                                                <input type="hidden" name="floor_plan_id" value="<?=$list['floor_plan_id']?>">
                                                <input type="hidden" name="prop_id" value="<?=$list['prop_id']?>">
                                                <button class="btn btn-danger" name="floor-del" onclick="return confirm('Are you sure you want to delete this Floor Plan')">Delete</button>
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

    <script>

// floor plan add
document.querySelector('.floor-add-btn').addEventListener('click', function() {
        const floorContainer = document.getElementById('floor-container');
        const newFloorInput = document.createElement('div');
        newFloorInput.className = 'row mb-3';

        newFloorInput.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Floor Image</label>
                <input type="file" class="form-control" name="property_floor_img[]" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Floor Name</label>
                <input type="Text" class="form-control" name="property_floor_name[]" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="floor-remove-btn btn btn-danger">Remove</button>
            </div>
        `;

        floorContainer.appendChild(newFloorInput);

        // Add event listener to the remove button
        newFloorInput.querySelector('.floor-remove-btn').addEventListener('click', function() {
            floorContainer.removeChild(newFloorInput);
        });
    });


    </script>