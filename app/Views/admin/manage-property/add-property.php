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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Property</a></li>
                                <li class="breadcrumb-item active">Add </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Add Property</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo base_url()?>admin/add-property-function" method="POST" enctype="multipart/form-data" >
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Property Name</label>
                                        <input type="text" id="title" class="form-control" name="prop_name">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="slug" class="form-label">Slug</label>
                                        <input type="text" id="slug" class="form-control" name="prop_slug">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="package_img_prev" class="form-label">Property Logo</label>
                                        <input type="file" class="form-control" name="prop_logo" id="package_img_prev" onchange="previewImage(event)" required>
                                    </div>
                                    <div class="mb-3 col-md-6 img_div">
                                        <label for="imagePreview" class="form-label">Image Preview</label>
                                        <img id="imagePreview" src="<?php echo base_url()?>public/admin/assets/images/image.png" alt="Image Preview" style=" max-width: auto; height: 100px;border:1px solid gray">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label"> Property Type</label>
                                        <select name="prop_type" class="form-control" required>
                                            <option value="">Select Property Type</option>
                                            <?php
                                                foreach($prop_type_data as $prop_type_list){
                                            ?>
                                            <option value="<?=$prop_type_list['prop_type_id']?>"><?=$prop_type_list['prop_type_name']?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6 ">
                                        <label class="form-label"> Property Status</label>
                                        <select name="prop_status" class="form-control" required>
                                            <option value="">Select Property Type</option>
                                            <?php
                                                foreach($prop_status_data as $prop_status_list){
                                            ?>
                                            <option value="<?=$prop_status_list['prop_status_id']?>"><?=$prop_status_list['prop_status_name']?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="package_img_prev" class="form-label">Property Cover</label>
                                        <input type="file" class="form-control" name="prop_img" id="package_img_prev2" onchange="previewImage2(event)" required>
                                    </div>
                                    <div class="mb-3 col-md-6 img_div">
                                        <label for="imagePreview2" class="form-label">Image Preview</label>
                                        <img id="imagePreview2" src="<?php echo base_url()?>public/admin/assets/images/image.png" alt="Image Preview" style="max-width: auto; height: 100px; border: 1px solid gray">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Property Tagline</label>
                                        <input type="text" class="form-control" name="prop_tagline">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Property Price</label>
                                        <input type="text" class="form-control" name="prop_price">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Property Area</label>
                                        <input type="text" class="form-control" name="prop_area">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Property Hrera</label>
                                        <input type="text" class="form-control" name="prop_rera">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="title" class="form-label">Property Location</label>
                                        <select name="prop_location" class="form-control" required>
                                            <option value="">Select Property Location</option>
                                            <?php
                                                foreach($location_data as $prop_loc_list){
                                            ?>
                                            <option value="<?=$prop_loc_list['location_id']?>"><?=$prop_loc_list['location_name']?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label"> Developer / Builder</label>
                                        <select name="prop_developer" class="form-control" required>
                                            <option value="">Select Property Type</option>
                                            <?php
                                                foreach($builder_data as $prop_dev_list){
                                            ?>
                                            <option value="<?=$prop_dev_list['builder_id']?>"><?=$prop_dev_list['builder_name']?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="title" class="form-label">Property Configuration ( 2 BHK / 3 BHK / 4 BHK )</label>
                                        <input type="text" class="form-control" name="prop_configuration">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Site Plan</label>
                                        <input type="file" class="form-control" name="prop_sitplan">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Location Map</label>
                                        <input type="file" class="form-control" name="prop_map">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" name="prop_meta_title">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="title" class="form-label">Meta Keyword</label>
                                        <input type="text" class="form-control" name="prop_meta_keyword">
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Meta Description</label>
                                        <textarea id="mytextarea" class="mb-3" name="prop_meta_desc"></textarea>
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label mb-3">Select Amenities</label><br>
                                            <div class="row">
                                                <?php
                                                    foreach($prop_spec_data as $ps_list){
                                                ?>
                                                    <label class="col-lg-3 mb-3">
                                                        <input type="checkbox" name="prop_amenities[]" value="<?= $ps_list['prop_specification_id'] ?>">
                                                        <?= ($ps_list['prop_specification_name']) ?> 
                                                    </label>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                    <div id="floor-container" class="mb-3 add_field_boxx">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Floor Image</label>
                                                <input type="file" class="form-control" name="property_floor_img[]">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">Floor Name</label>
                                                <input type="Text" class="form-control" name="property_floor_name[]">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="floor-add-btn btn btn-success">Add More</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="gallery-container" class="mb-3 add_field_boxx">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Gallery</label>
                                                <input type="file" class="form-control" name="property_gallery[]">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="gallery-add-btn btn btn-success">Add More</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Property Description</label>
                                        <textarea id="mytextarea" class="mb-3" name="prop_desc"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Property Price List</label>
                                        <textarea id="mytextarea" class="mb-3" name="prop_price_list"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Property Location Advantages</label>
                                        <textarea id="mytextarea" class="mb-3" name="prop_location_advantage"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="simpleinput" class="form-label"> Property Highlights</label>
                                        <textarea id="mytextarea" class="mb-3" name="prop_key_feature"></textarea>
                                    </div>
                                <label class="col-lg-3 toggle-container">
                                    <input type="checkbox" name="prop_featured" value="1" id="prop_featured">
                                    <span class="toggle-slider"></span>
                                    Is Featured
                                </label>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-2" name="property_add">Submit</button>
                                    </div>
                                </div>
                                <!-- <label class="col-lg-3 ">
                                    <input type="checkbox" name="prop_featured" value="1">
                                    Is Featured
                                </label> -->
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


    <script>
// gallery add fielsd button 
document.querySelector('.gallery-add-btn').addEventListener('click', function() {
        const galleryContainer = document.getElementById('gallery-container');
        const newGalleryInput = document.createElement('div');
        newGalleryInput.className = 'row mb-3';

        newGalleryInput.innerHTML = `
            <div class="col-md-6">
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

// floor plan

document.querySelector('.floor-add-btn').addEventListener('click', function() {
        const floorContainer = document.getElementById('floor-container');
        const newFloorInput = document.createElement('div');
        newFloorInput.className = 'row mb-3';

        newFloorInput.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Floor Image</label>
                <input type="file" class="form-control" name="property_floor_img[]">
            </div>
            <div class="col-md-5">
                <label class="form-label">Floor Name</label>
                <input type="Text" class="form-control" name="property_floor_name[]">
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


    function previewImage2(event) {
    const input = event.target;
    const imagePreview = document.getElementById('imagePreview2');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            imagePreview.src = e.target.result; // Set the image src to the file's data URL
        };
        reader.readAsDataURL(input.files[0]); // Read the file as a data URL
    } else {
        imagePreview.src = '<?php echo base_url()?>assets/images/image.png'; // Reset to default preview image
    }
}

document.getElementById('prop_featured').addEventListener('change', function() {
    if (this.checked) {
        console.log('Is Featured: Yes');
    } else {
        console.log('Is Featured: No');
    }
});




    </script>