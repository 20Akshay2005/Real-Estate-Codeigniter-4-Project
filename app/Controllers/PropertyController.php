<?php

namespace App\Controllers;
use App\Models\PropertyModel;
use App\Models\PropTypeModel;
use App\Models\PropStatusModel;
use App\Models\LocationModel;
use App\Models\BuilderModel;
use App\Models\PropSpecModel;
use App\Models\GalleryModel;
use App\Models\FloorModel;

class PropertyController extends BaseController
{
// to show add property form
public function index(){
    $PropTypeModel = new PropTypeModel();
    $PropStatusModel = new PropStatusModel();
    $LocationModel = new LocationModel();
    $BuilderModel = new BuilderModel();
    $PropSpecModel = new PropSpecModel();

    $data = [
        'prop_type_data' => $PropTypeModel->findAll(),
        'prop_status_data' => $PropStatusModel->findAll(),
        'location_data' => $LocationModel->findAll(),
        'builder_data' => $BuilderModel->findAll(),
        'prop_spec_data' => $PropSpecModel->findAll(),
    ];

    return view('admin/manage-property/add-property', $data);
}
// to insert data into database
public function AddPropertyFunction(){
    $PropertyModel = new PropertyModel();
    $GalleryModel = new GalleryModel();
    $FloorModel = new FloorModel();

    // existing slug
    $prop_slug = $this->request->getVar('prop_slug');
    $existingProp_slug = $PropertyModel->where('prop_slug', $prop_slug)->first();

    if ($existingProp_slug) {
        die('Slug already exists, please use a different slug.');
    }


    // /for logo image
    $prop_logo = $this->request->getFile('prop_logo');
    if($prop_logo->isValid()){
        $prop_logo_random_name = $prop_logo->getRandomName();
        $prop_logo_upload_path = "public/admin/uploads/property-upload/";
        $prop_logo->move($prop_logo_upload_path,$prop_logo_random_name);
        $prop_logo_name = $prop_logo_upload_path.$prop_logo_random_name;
    }
    // for cover image
    $prop_img = $this->request->getFile('prop_img');
    if($prop_img->isValid()){
        $prop_img_random_name = $prop_img->getRandomName();
        $prop_img_upload_path = "public/admin/uploads/property-upload/";
        $prop_img->move($prop_img_upload_path,$prop_img_random_name);
        $prop_img_name = $prop_img_upload_path.$prop_img_random_name;
    }
    // for location
    $prop_map = $this->request->getFile('prop_map');
    if($prop_map->isValid()){
        $location_random_name = $prop_map->getRandomName();
        $location_upload_path = "public/admin/uploads/property-upload/";
        $prop_map->move($location_upload_path,$location_random_name);
        $prop_map_name = $location_upload_path.$location_random_name;
    }

    // for sitemap
    $prop_sitplan = $this->request->getFile('prop_sitplan');
    if($prop_sitplan->isValid()){
        $prop_siteplan_random_name = $prop_sitplan->getRandomName();
        $prop_siteplan_upload_path = "public/admin/uploads/property-upload/";
        $prop_sitplan->move($prop_siteplan_upload_path,$prop_siteplan_random_name);
        $prop_sitplan_name = $prop_siteplan_upload_path.$prop_siteplan_random_name;
    }

    // for featured
    $prop_featured = $this->request->getVar('prop_featured');
    if(empty($prop_featured)){
        $prop_featured  = 0;
    }else{
        $prop_featured = 1;
    }

    // for amenities
    $prop_amenities = $this->request->getVar('prop_amenities');
    $amenities = json_encode($prop_amenities);

    $data = [
        'prop_name' => $this->request->getVar('prop_name'),
        'prop_slug' => $this->request->getVar('prop_slug'),
        'prop_logo' => $prop_logo_name,
        'prop_type' => $this->request->getVar('prop_type'),
        'prop_img' => $prop_img_name,
        'prop_status' => $this->request->getVar('prop_status'),
        'prop_tagline' => $this->request->getVar('prop_tagline'),
        'prop_price' => $this->request->getVar('prop_price'),
        'prop_area' => $this->request->getVar('prop_area'),
        'prop_location' => $this->request->getVar('prop_location'),
        'prop_rera' => $this->request->getVar('prop_rera'),
        'prop_developer' => $this->request->getVar('prop_developer'),
        'prop_configuration' => $this->request->getVar('prop_configuration'),
        'prop_sitplan' => $prop_sitplan_name,
        'prop_map' => $prop_map_name,
        'prop_amenities' => $amenities,
        'prop_desc' => $this->request->getVar('prop_desc'),
        'prop_price_list' => $this->request->getVar('prop_price_list'),
        'prop_location_advantage' => $this->request->getVar('prop_location_advantage'),
        'prop_key_feature' => $this->request->getVar('prop_key_feature'),
        'prop_meta_title' => $this->request->getVar('prop_meta_title'),
        'prop_meta_keyword' => $this->request->getVar('prop_meta_keyword'),
        'prop_meta_desc' => $this->request->getVar('prop_meta_desc'),
        'prop_featured' => $prop_featured,
    ];

    $PropertyModel->save($data);

    $lastInsertId = $PropertyModel->getInsertID();

    // /for ploaading gallery files
    $gallery_images = $this->request->getFileMultiple('property_gallery');

    if ($gallery_images) {
        foreach ($gallery_images as $gallery_image) {
            if ($gallery_image->isValid() && !$gallery_image->hasMoved()) {
                $gallery_random_name = $gallery_image->getRandomName();
                $gallery_upload_path = "public/admin/uploads/gallery-upload/";
                $gallery_image->move($gallery_upload_path, $gallery_random_name);
                $property_gallery_name = $gallery_upload_path.$gallery_random_name;

                $gallery_data = [
                    'property_id' => $lastInsertId,
                    'property_gallery' => $property_gallery_name,
                ];
                $GalleryModel->save($gallery_data);
            }
        }
    }

    // for floor plan 
    $floor_images = $this->request->getFileMultiple('property_floor_img');
    $floor_names = $this->request->getVar('property_floor_name');

    if ($floor_images && $floor_names) {
        foreach ($floor_images as $index => $floor_image) {
            if ($floor_image->isValid() && !$floor_image->hasMoved()) {
                $floor_random_name = $floor_image->getRandomName();
                $floor_upload_path = "public/admin/uploads/floor-upload/";
                $floor_image->move($floor_upload_path, $floor_random_name);
                $floor_image_name = $floor_upload_path.$floor_random_name;

                $floor_name = isset($floor_names[$index]) ? $floor_names[$index] : '';

                $floor_data = [
                    'property_id' => $lastInsertId,
                    'floor_plan_img' => $floor_image_name,
                    'floor_plan_name' => $floor_name,
                ];
                $FloorModel->save($floor_data);
            }
        }
    }

    return  redirect()->to('admin/manage-property/property-list');
}

//========================= to show property list ======================
public function PropertyList(){
    $PropertyModel = new PropertyModel();
    $property['property_data'] = $PropertyModel
    ->select('property.*, property_types.prop_type_name')
    ->join('property_types', 'property_types.prop_type_id = property.prop_type')
    ->findAll();

    return view('admin/manage-property/property-list',$property);

}
// delete property function
public function DeletePropertyFunction(){
    $PropertyModel = new PropertyModel();
    $prop_id = $this->request->getVar('prop_id');
    $PropertyModel->delete(['prop_id',$prop_id]);
    return redirect()->to('admin/manage-property/property-list');
}

// to show edit form
public function EditPropertyShow(){
    
    $PropTypeModel = new PropTypeModel();
    $PropStatusModel = new PropStatusModel();
    $LocationModel = new LocationModel();
    $BuilderModel = new BuilderModel();
    $PropSpecModel = new PropSpecModel();
    $PropertyModel = new PropertyModel();

    $data = [
        'prop_type_data' => $PropTypeModel->findAll(),
        'prop_status_data' => $PropStatusModel->findAll(),
        'location_data' => $LocationModel->findAll(),
        'builder_data' => $BuilderModel->findAll(),
        'prop_spec_data' => $PropSpecModel->findAll(),
    ];
    

    $get_link = service('uri');
    $prop_id = $get_link->getSegment(4);
    $property = $PropertyModel
        ->select('
            property.*,
            property_types.*,
            property_status.*,
            locations.*,
            builders.*
        ')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type', 'left')
        ->join('property_status', 'property_status.prop_status_id = property.prop_status', 'left')
        ->join('locations', 'locations.location_id = property.prop_location', 'left')
        ->join('builders', 'builders.builder_id = property.prop_developer', 'left')
        ->where('property.prop_id', $prop_id)
        ->first();

        $prop_amenities = json_decode($property['prop_amenities'], true);

    $prop_data = [
        'prop_id' => $property['prop_id'],
        'prop_name' => $property['prop_name'],
        'prop_slug' => $property['prop_slug'],
        'prop_logo' => $property['prop_logo'],
        'prop_type' => $property['prop_type'],
        'prop_img' => $property['prop_img'],
        'prop_status' => $property['prop_status'],
        'prop_tagline' => $property['prop_tagline'],
        'prop_price' => $property['prop_price'],
        'prop_area' => $property['prop_area'],
        'prop_location' => $property['prop_location'],
        'prop_rera' => $property['prop_rera'],
        'prop_developer' => $property['prop_developer'],
        'prop_configuration' => $property['prop_configuration'],
        'prop_sitplan' => $property['prop_sitplan'],
        'prop_map' => $property['prop_map'],
        'prop_amenities' =>  $prop_amenities,
        'prop_desc' => $property['prop_desc'],
        'prop_price_list' => $property['prop_price_list'],
        'prop_location_advantage' => $property['prop_location_advantage'],
        'prop_key_feature' => $property['prop_key_feature'],
        'prop_meta_title' => $property['prop_meta_title'],
        'prop_meta_keyword' => $property['prop_meta_keyword'],
        'prop_meta_desc' => $property['prop_meta_desc'],
        'prop_featured' => $property['prop_featured'],
    ];

    return view('admin/manage-property/property-edit',array_merge($data, $prop_data));

} 
// to edit property
public function EditPropertyFunction(){
    $PropertyModel = new PropertyModel();
    $prop_id = $this->request->getVar('prop_id');
    $prop_logo = $this->request->getFile('prop_logo');
    $prop_img = $this->request->getFile('prop_img');
    $prop_sitplan = $this->request->getFile('prop_sitplan');
    $prop_map = $this->request->getFile('prop_map');

    // for logog img
    if(isset($prop_logo) && $prop_logo->isValid()){
        $prop_logo_random_name = $prop_logo->getRandomName();
        $prop_logo_upload_path = "public/admin/uploads/property-upload/";
        $prop_logo->move($prop_logo_upload_path,$prop_logo_random_name);
        $prop_logo_name = $prop_logo_upload_path.$prop_logo_random_name;
    }else{
        $prop_logo_name = $this->request->getVar('prop_logo_hidden');
    }

    // for cover image
    if(isset($prop_img) && $prop_img->isValid()){
        $prop_img_random_name = $prop_img->getRandomName();
        $prop_img_upload_path = "public/admin/uploads/property-upload/";
        $prop_img->move($prop_img_upload_path,$prop_img_random_name);
        $prop_img_name = $prop_img_upload_path.$prop_img_random_name;
    }else{
        $prop_img_name = $this->request->getVar('prop_img_hidden');
    }

    // for siteplan 
    if(isset($prop_sitplan) && $prop_sitplan->isValid()){
        $prop_siteplan_random_name = $prop_sitplan->getRandomName();
        $prop_siteplan_upload_path = "public/admin/uploads/property-upload/";
        $prop_sitplan->move($prop_siteplan_upload_path,$prop_siteplan_random_name);
        $prop_sitplan_name = $prop_siteplan_upload_path.$prop_siteplan_random_name;
    }else{
        $prop_sitplan_name = $this->request->getVar('prop_sitplan_hidden');
    }
    // for location 
    if(isset($prop_map) && $prop_map->isValid()){
        $location_random_name = $prop_map->getRandomName();
        $location_upload_path = "public/admin/uploads/property-upload/";
        $prop_map->move($location_upload_path,$location_random_name);
        $prop_map_name = $location_upload_path.$location_random_name;
    }else{
        $prop_map_name = $this->request->getVar('prop_map_hidden');
    }

    $prop_featured = $this->request->getVar('prop_featured');
    if(empty($prop_featured)){
        $prop_featured  = 0;
    }else{
        $prop_featured = 1;
    }

    // for amenities
    $prop_amenities = $this->request->getVar('prop_amenities');
    $amenities = json_encode($prop_amenities);
    
    $data = [
        'prop_name' => $this->request->getVar('prop_name'),
        'prop_slug' => $this->request->getVar('prop_slug'),
        'prop_logo' => $prop_logo_name,
        'prop_type' => $this->request->getVar('prop_type'),
        'prop_img' => $prop_img_name,
        'prop_status' => $this->request->getVar('prop_status'),
        'prop_tagline' => $this->request->getVar('prop_tagline'),
        'prop_price' => $this->request->getVar('prop_price'),
        'prop_area' => $this->request->getVar('prop_area'),
        'prop_location' => $this->request->getVar('prop_location'),
        'prop_rera' => $this->request->getVar('prop_rera'),
        'prop_developer' => $this->request->getVar('prop_developer'),
        'prop_configuration' => $this->request->getVar('prop_configuration'),
        'prop_sitplan' => $prop_sitplan_name,
        'prop_map' => $prop_map_name,
        'prop_amenities' => $amenities,
        'prop_desc' => $this->request->getVar('prop_desc'),
        'prop_price_list' => $this->request->getVar('prop_price_list'),
        'prop_location_advantage' => $this->request->getVar('prop_location_advantage'),
        'prop_key_feature' => $this->request->getVar('prop_key_feature'),
        'prop_meta_title' => $this->request->getVar('prop_meta_title'),
        'prop_meta_keyword' => $this->request->getVar('prop_meta_keyword'),
        'prop_meta_desc' => $this->request->getVar('prop_meta_desc'),
        'prop_featured' => $prop_featured,
    ];

    $PropertyModel->update($prop_id,$data);

    return redirect()->to('admin/manage-property/property-list');

}

//  to show gallery list page 
public function PropertyGalleryShow(){
    $PropertyModel = new PropertyModel();
    $GalleryModel = new GalleryModel();
    $get_link = service('uri');
    $prop_id = $get_link->getSegment(4);
    $gallery['prop_id'] = $prop_id;
    $gallery['gallery_data'] = $GalleryModel
    ->select('gallery.*, property.*') // select required columns
    ->join('property', 'property.prop_id = gallery.property_id') // adjust table/column names as needed
    ->where('gallery.property_id', $prop_id)
    ->findAll();
        
    return view('admin/manage-property/gallery',$gallery);

}
// dlete gallery image 
public function DeletePropertyGallery(){
    $GalleryModel = new GalleryModel();
    $gallery_id = $this->request->getVar('gallery_id');
    $prop_id = $this->request->getVar('prop_id');

    $GalleryModel->delete(['gallery_id',$gallery_id]);

    return redirect()->to('http://localhost/code-real/admin/manage-property/gallery/'.$prop_id);
    
}

//  Add Gallery Image 
public function AddPropertyGallery(){
    $GalleryModel = new GalleryModel();
    $prop_id = $this->request->getVar('prop_id');

    $gallery_images = $this->request->getFileMultiple('property_gallery');

    if ($gallery_images) {
        foreach ($gallery_images as $gallery_image) {
            if ($gallery_image->isValid() && !$gallery_image->hasMoved()) {
                $gallery_random_name = $gallery_image->getRandomName();
                $gallery_upload_path = "public/admin/uploads/gallery-upload/";
                $gallery_image->move($gallery_upload_path, $gallery_random_name);
                $property_gallery_name = $gallery_upload_path.$gallery_random_name;

                $gallery_data = [
                    'property_id' => $prop_id,
                    'property_gallery' => $property_gallery_name,
                ];
                $GalleryModel->save($gallery_data);
            }
        }
    }
        return redirect()->to('http://localhost/code-real/admin/manage-property/gallery/'.$prop_id);
} 

// to show property floor list
public function PropertyFloorShow(){
    $PropertyModel = new PropertyModel();
    $FloorModel = new FloorModel();
    $get_link = service('uri');
    $prop_id = $get_link->getSegment(4);
    $floor['prop_id'] = $prop_id;
    $floor['floor_data'] = $FloorModel
    ->select('floor_plan.*, property.*') // select required columns
    ->join('property', 'property.prop_id = floor_plan.property_id') // adjust table/column names as needed
    ->where('floor_plan.property_id', $prop_id)
    ->findAll();
        
    return view('admin/manage-property/property-floor',$floor);

}
// delete property floor
public function DeletePopertyFloor(){
    $PropertyModel = new PropertyModel();
    $FloorModel = new FloorModel();

    $prop_id = $this->request->getVar('prop_id');
    $floor_plan_id = $this->request->getVar('floor_plan_id');

    $FloorModel->delete(['floor_plan_id',$floor_plan_id]);

    return redirect()->to('http://localhost/code-real/admin/manage-property/property-floor/'.$prop_id);

}

// to add Property FLoor
public function AddPropertyFloor(){
    $PropertyModel = new PropertyModel();
    $FloorModel = new FloorModel();
    $prop_id = $this->request->getVar('prop_id');

    $floor_images = $this->request->getFileMultiple('property_floor_img');
    $floor_names = $this->request->getVar('property_floor_name');
    if ($floor_images && $floor_names) {
        foreach ($floor_images as $index => $floor_image) {
            if ($floor_image->isValid() && !$floor_image->hasMoved()) {
                $floor_random_name = $floor_image->getRandomName();
                $floor_upload_path = "public/admin/uploads/floor-upload/";
                $floor_image->move($floor_upload_path, $floor_random_name);
                $floor_image_name = $floor_upload_path.$floor_random_name;

                $floor_name = isset($floor_names[$index]) ? $floor_names[$index] : '';

                $floor_data = [
                    'property_id' => $prop_id,
                    'floor_plan_img' => $floor_image_name,
                    'floor_plan_name' => $floor_name,
                ];
                $FloorModel->save($floor_data);
            }
        }
    }

    return redirect()->to('http://localhost/code-real/admin/manage-property/property-floor/'.$prop_id);

}

// property active status
public function PropertyActiveFunction()
{
    $PropertyModel = new PropertyModel();
    $prop_id = $this->request->getVar('prop_id');
    $property = $PropertyModel->where('prop_id', $prop_id)->first();

    if ($property) {
        $prop_active_status = (int) $property['prop_active_status']; // Cast to int for reliable comparison

        $newStatus = $prop_active_status === 1 ? 0 : 1;

        $PropertyModel->update($prop_id, ['prop_active_status' => $newStatus]);
    }

    return redirect()->to('admin/manage-property/property-list');
}




}