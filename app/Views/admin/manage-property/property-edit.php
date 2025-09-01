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
                  <form action="<?php echo base_url()?>admin/edit-property-function" method="POST" enctype="multipart/form-data" >
                     <input type="hidden" name="prop_id"  value="<?=$prop_id?>">
                     <div class="row">
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Property Name</label>
                           <input type="text" id="title" class="form-control" name="prop_name" value="<?=$prop_name?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="slug" class="form-label">Slug</label>
                           <input type="text" id="slug" class="form-control" name="prop_slug" value="<?=$prop_slug?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="package_img_prev" class="form-label">Property Logo</label>
                           <input type="file" class="form-control" name="prop_logo" id="package_img_prev" onchange="previewImage(event)" >
                           <input type="hidden" name="prop_logo_hidden" value="<?=$prop_logo?>">
                        </div>
                        <div class="mb-3 col-md-6 img_div">
                           <label for="imagePreview" class="form-label">Image Preview</label>
                           <img id="imagePreview" src="<?php echo base_url()?><?=$prop_logo?>" alt="Image Preview" style=" max-width: auto; height: 100px;border:1px solid gray">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label class="form-label"> Property Type</label>
                           <?php
                              $selected_prop_type_name = '';
                              foreach ($prop_type_data as $prop_type_list) {
                                  if ($prop_type_list['prop_type_id'] == $prop_type) {
                                      $selected_prop_type_name = $prop_type_list['prop_type_name'];
                                      break;
                                  }
                              }
                              ?>
                           <select name="prop_type" class="form-control" required>
                              <option value="<?= $prop_type ?>"><?= $selected_prop_type_name ?></option>
                              <?php foreach ($prop_type_data as $prop_type_list): ?>
                              <?php if ($prop_type_list['prop_type_id'] != $prop_type): ?>
                              <option value="<?= $prop_type_list['prop_type_id'] ?>">
                                 <?= $prop_type_list['prop_type_name'] ?>
                              </option>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <div class="mb-3 col-md-6 ">
                           <label class="form-label"> Property Status</label>
                           <?php
                              $selected_prop_status_name = '';
                              foreach ($prop_status_data as $prop_status_list) {
                                  if ($prop_status_list['prop_status_id'] == $prop_status) {
                                      $selected_prop_status_name = $prop_status_list['prop_status_name'];
                                      break;
                                  }
                              }
                              ?>
                           <select name="prop_status" class="form-control" required>
                              <!-- Step 2: Show the selected option first -->
                              <option value="<?= $prop_status ?>"><?= $selected_prop_status_name ?></option>
                              <!-- Step 3: Show the rest of the options, excluding the selected one -->
                              <?php foreach ($prop_status_data as $prop_status_list): ?>
                              <?php if ($prop_status_list['prop_status_id'] != $prop_status): ?>
                              <option value="<?= $prop_status_list['prop_status_id'] ?>">
                                 <?= $prop_status_list['prop_status_name'] ?>
                              </option>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="package_img_prev" class="form-label">Property Cover</label>
                           <input type="file" class="form-control" name="prop_img" id="package_img_prev2" onchange="previewImage2(event)" >
                           <input type="hidden" name="prop_img_hidden" value="<?=$prop_img?>">
                        </div>
                        <div class="mb-3 col-md-6 img_div">
                           <label for="imagePreview2" class="form-label">Image Preview</label>
                           <img id="imagePreview2" src="<?php echo base_url()?><?=$prop_img?>" alt="Image Preview" style="max-width: auto; height: 100px; border: 1px solid gray">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Property Tagline</label>
                           <input type="text" class="form-control" name="prop_tagline" value="<?=$prop_tagline?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Property Price</label>
                           <input type="text" class="form-control" name="prop_price" value="<?=$prop_price?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Property Area</label>
                           <input type="text" class="form-control" name="prop_area" value="<?=$prop_area?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Property Hrera</label>
                           <input type="text" class="form-control" name="prop_rera" value="<?=$prop_rera?>">
                        </div>
                        <div class="mb-3 col-md-4">
                           <label for="title" class="form-label">Property Location</label>
                           <?php
                              $selected_location_name = '';
                              foreach ($location_data as $prop_loc_list) {
                                  if ($prop_loc_list['location_id'] == $prop_location) {
                                      $selected_location_name = $prop_loc_list['location_name'];
                                      break;
                                  }
                              }
                              ?>
                           <select name="prop_location" class="form-control" required>
                              <!-- Step 2: Show the selected option first -->
                              <option value="<?= $prop_location ?>"><?= $selected_location_name ?></option>
                              <!-- Step 3: Show the rest of the options, excluding the selected one -->
                              <?php foreach ($location_data as $prop_loc_list): ?>
                              <?php if ($prop_loc_list['location_id'] != $prop_location): ?>
                              <option value="<?= $prop_loc_list['location_id'] ?>">
                                 <?= $prop_loc_list['location_name'] ?>
                              </option>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <div class="mb-3 col-md-4">
                           <label class="form-label"> Developer / Builder</label>
                           <?php
                              // Assume $prop_developer is your selected developer ID from the property table
                              // Assume $builder_data is your array of developers from the database
                              
                              // Step 1: Get the name of the selected developer
                              $selected_developer_name = '';
                              foreach ($builder_data as $prop_dev_list) {
                                  if ($prop_dev_list['builder_id'] == $prop_developer) {
                                      $selected_developer_name = $prop_dev_list['builder_name'];
                                      break;
                                  }
                              }
                              ?>
                           <select name="prop_developer" class="form-control" required>
                              <!-- Step 2: Show the selected option first -->
                              <option value="<?= $prop_developer ?>"><?= $selected_developer_name ?></option>
                              <!-- Step 3: Show the rest of the options, excluding the selected one -->
                              <?php foreach ($builder_data as $prop_dev_list): ?>
                              <?php if ($prop_dev_list['builder_id'] != $prop_developer): ?>
                              <option value="<?= $prop_dev_list['builder_id'] ?>">
                                 <?= $prop_dev_list['builder_name'] ?>
                              </option>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <div class="mb-3 col-md-4">
                           <label for="title" class="form-label">Property Configuration ( 2 BHK / 3 BHK / 4 BHK )</label>
                           <input type="text" class="form-control" name="prop_configuration" value="<?=$prop_configuration?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Site Plan</label>
                           <input type="file" class="form-control" name="prop_sitplan" >
                           <input type="hidden" name="prop_sitplan_hidden" value="<?=$prop_sitplan?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Location Map</label>
                           <input type="file" class="form-control" name="prop_map">
                           <input type="hidden" name="prop_map_hidden" value="<?=$prop_map?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Meta Title</label>
                           <input type="text" class="form-control" name="prop_meta_title" value="<?=$prop_meta_title?>">
                        </div>
                        <div class="mb-3 col-md-6">
                           <label for="title" class="form-label">Meta Keyword</label>
                           <input type="text" class="form-control" name="prop_meta_keyword" value="<?=$prop_meta_keyword?>">
                        </div>
                        <div class="mb-3">
                           <label for="simpleinput" class="form-label"> Meta Description</label>
                           <textarea id="mytextarea" class="mb-3" name="prop_meta_desc"><?=$prop_meta_desc?></textarea>
                        </div>
                        <div class="mb-3 col-md-12">
                           <label class="form-label mb-3">Select Amenities</label><br>
                           <div class="row">
                              <?php foreach($prop_spec_data as $ps_list): ?>
                              <label class="col-lg-3 mb-3">
                              <input type="checkbox" name="prop_amenities[]" value="<?= $ps_list['prop_specification_id'] ?>" 
                                 <?= (in_array($ps_list['prop_specification_id'], $prop_amenities)) ? 'checked' : '' ?>>
                              <?= $ps_list['prop_specification_name'] ?>
                              </label>
                              <?php endforeach; ?>
                           </div>
                        </div>
                        <div class="mb-3">
                           <label for="simpleinput" class="form-label"> Property Description</label>
                           <textarea id="mytextarea" class="mb-3" name="prop_desc"><?=$prop_desc?></textarea>
                        </div>
                        <div class="mb-3">
                           <label for="simpleinput" class="form-label"> Property Price List</label>
                           <textarea id="mytextarea" class="mb-3" name="prop_price_list"><?=$prop_price_list?></textarea>
                        </div>
                        <div class="mb-3">
                           <label for="simpleinput" class="form-label"> Property Location Advantages</label>
                           <textarea id="mytextarea" class="mb-3" name="prop_location_advantage"><?=$prop_location_advantage?></textarea>
                        </div>
                        <div class="mb-3">
                           <label for="simpleinput" class="form-label"> Property Highlights</label>
                           <textarea id="mytextarea" class="mb-3" name="prop_key_feature"><?=$prop_key_feature?></textarea>
                        </div>
                        <label class="col-lg-3 toggle-container">
                        <input 
                           type="checkbox" 
                           name="prop_featured" 
                           value="1" 
                           id="prop_featured" 
                           <?= $prop_featured   == 1 ? 'checked' : ''; ?>>
                        <span class="toggle-slider"></span>
                        Is Featured
                        </label>
                        <div class="col-md-12 ">
                           <button type="submit" class="btn btn-primary mb-2" name="property_add">Submit</button>
                        </div>
                     </div>
                     <!-- <label class="col-lg-3 ">
                        <input type="checkbox" name="prop_featured" value="1">
                        Is Featured
                        </label> -->
                  </form>
               </div>
               <!-- end card-body-->
            </div>
            <!-- end card-->
         </div>
         <!-- end col-->
      </div>
      <!-- end row-->
   </div>
   <!-- container -->
</div>
<!-- content -->
<?php include('app/Views/admin/include/themesetting.php'); ?>
<?php include('app/Views/admin/include/footer.php'); ?>
<script>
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