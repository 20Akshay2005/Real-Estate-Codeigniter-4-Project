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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property Gallery</a></li>
                                <li class="breadcrumb-item active">Add </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Add Gallery</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/add-property-gallery-function" method="POST" enctype="multipart/form-data" >
                                <input type="hidden" name="prop_id" value="<?=$prop_id?>">
                                <div class="row">
                                    <div id="gallery-container" class="mb-3 ">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <label class="form-label">Gallery</label>
                                                <input type="file" class="form-control" name="property_gallery[]">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="gallery-add-btn btn btn-success">Add More</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="gallery_add">Submit</button>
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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property Gallery</a></li>
                                <li class="breadcrumb-item active">List </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Gallery List</h4>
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
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i = 1;
                                    foreach($gallery_data as $list){
                                    ?>
                                    <tr>
                                        <td><?=$i++?></td>
                                        <td class="all"> <?= $list['prop_name'] ?> </td>
                                        <td class="all"> 
                                             <img src="<?php echo base_url()?><?= $list['property_gallery'] ?> " height="100px" width="120px">
                                        </td>
                                        <td class="d-flex">
                                            <form action="<?php echo base_url()?>admin/delete-property-gallery" method="post">
                                                <input type="hidden" name="gallery_id" value="<?=$list['gallery_id']?>">
                                                <input type="hidden" name="prop_id" value="<?=$list['prop_id']?>">
                                                <button class="btn btn-danger" name="gallery-del" onclick="return confirm('Are you sure you want to delete this Gallery')">Delete</button>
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

// gallery add fielsd button 
document.querySelector('.gallery-add-btn').addEventListener('click', function() {
        const galleryContainer = document.getElementById('gallery-container');
        const newGalleryInput = document.createElement('div');
        newGalleryInput.className = 'row mb-3';

        newGalleryInput.innerHTML = `
            <div class="col-md-10">
                <label class="form-label">Gallery</label>
                <input type="file" class="form-control" name="property_gallery[]">
            </div>
            <div class="col-md-2">
                <button type="button" class="remove-btn btn btn-danger">Remove</button>
            </div>
        `;

        galleryContainer.appendChild(newGalleryInput);

        // Add event listener to the remove button
        newGalleryInput.querySelector('.remove-btn').addEventListener('click', function() {
            galleryContainer.removeChild(newGalleryInput);
        });
    });
    </script>