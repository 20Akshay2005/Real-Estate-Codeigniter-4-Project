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
use App\Models\BlogModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    // for header
    public function header(){
        $PropTypeModel = new PropTypeModel();
        $prop_type['prop_type_data'] = $PropTypeModel->findAll();
        return view('header',$prop_type); 
    }
    // for footer
    public function footer(){
        $PropTypeModel = new PropTypeModel();
        $prop_type['prop_type_data'] = $PropTypeModel->findAll();
        return view('footer',$prop_type); 
    }

    // for home page 
    public function index(){
        $PropertyModel = new PropertyModel();
        $LocationModel = new LocationModel();
        $BuilderModel = new BuilderModel();
        $BlogModel = new BlogModel();
        $PropTypeModel = new PropTypeModel();

        // for prop_type
        $data['prop_type_data'] = $PropTypeModel->findAll();

        // for location
        $data['location_data'] = $LocationModel->findAll();
        // for builder 
        $data['builder_data'] = $BuilderModel->findAll();

        // Fetch latest 3 blog posts
        $data['blog_data'] = $BlogModel->orderBy('blog_id', 'DESC')->limit(3)->find();

        // for property
        $data['property_data'] = $PropertyModel
        ->select('property.*, property_types.*, locations.*')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type')
        ->join('locations', 'locations.location_id = property.prop_location')
        ->where('property.prop_featured', 1)
        ->where('property.prop_active_status', 1)
        ->findAll();

    
        return view('index',$data);
    }

    // for about
    public function AboutShow(){
        $PropTypeModel = new PropTypeModel();
        $TestimonialModel = new TestimonialModel();
        
        // Fetch data
        $prop_type['prop_type_data'] = $PropTypeModel->findAll();
        $testimonial['testimonial_data'] = $TestimonialModel->findAll();
        
        // Pass both prop_type and testimonial data to the view
        return view('about', [
            'prop_type_data' => $prop_type['prop_type_data'],
            'testimonial_data' => $testimonial['testimonial_data']
        ]);
    }
    // for contact page
    public function ContactShow(){
        $PropTypeModel = new PropTypeModel();
        $prop_type['prop_type_data'] = $PropTypeModel->findAll();
        return view('contact',$prop_type); 
    }

    // for blog frntd page
    public function BlogPageShow(){
        $PropTypeModel = new PropTypeModel();
        $BlogModel = new BlogModel();

        $data['prop_type_data'] = $PropTypeModel->findAll();

        // blog posts
        $data['blog_data'] = $BlogModel->findAll();
        return view('blogs',$data); 
        
    }

    // for blog detail
    public function BlogDetailFrnt(){
        $PropTypeModel = new PropTypeModel();
        $BlogModel = new BlogModel();

        $data['prop_type_data'] = $PropTypeModel->findAll();

        $data['blog_data'] = $BlogModel->orderBy('blog_id', 'DESC')->limit(3)->find();
        
        $get_link = service('uri');
        $blog_slug = $get_link->getSegment(2);
        $blog = $BlogModel->where('blog_slug',$blog_slug)->first();

        $data['blog_id'] = $blog['blog_id'];
        $data['blog_name'] = $blog['blog_name'];
        $data['blog_slug'] = $blog['blog_slug'];
        $data['blog_img'] = $blog['blog_img'];
        $data['blog_short_desc'] = $blog['blog_short_desc'];
        $data['blog_desc'] = $blog['blog_desc'];
        $data['blog_meta_title'] = $blog['blog_meta_title'];
        $data['blog_meta_keyword'] = $blog['blog_meta_keyword'];
        $data['blog_meta_desc'] = $blog['blog_meta_desc'];
        $data['created_at'] = $blog['created_at'];

        return view('blog-details',$data);

    }

    // for properties listing according to types
    public function ProjectsAccType(){
        $PropTypeModel = new PropTypeModel();
        $PropertyModel = new PropertyModel();
        $data['prop_type_data'] = $PropTypeModel->findAll();

        $get_link = service('uri');
        $prop_type_slug = $get_link->getSegment(2);
        $prop_type = $PropTypeModel->where('prop_type_slug', $prop_type_slug)->first();
        $prop_type_id = $prop_type['prop_type_id'];
        $prop_type_name = $prop_type['prop_type_name'];

        $property['prop_data'] = $PropertyModel
        ->select('property.*, property_types.*, locations.*')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type')
        ->join('locations', 'locations.location_id = property.prop_location')
        ->where('property.prop_type', $prop_type_id)      // Featured properties only
        ->where('property.prop_active_status', 1)   // Only active properties
        ->findAll();

    // Return the view with data
    return view('properties', [
        'prop_type_data' => $data['prop_type_data'],  // Property type data
        'prop_data' => $property['prop_data']  ,      // Property data (empty array if not found)
        'prop_type_name' => $prop_type_name
    ]);

    }

    //  to show properyies according to buiulders
    public function ProjectAccBuilder(){
        $PropTypeModel = new PropTypeModel();
        $PropertyModel = new PropertyModel();
        $BuilderModel = new BuilderModel();
        $data['prop_type_data'] = $PropTypeModel->findAll();


        $get_link = service('uri');
        $builder_slug = $get_link->getSegment(2);
        $builder = $BuilderModel->where('builder_slug', $builder_slug)->first();
        $builder_id = $builder['builder_id'];
        $builder_name = $builder['builder_name'];

        $property['prop_data'] = $PropertyModel
        ->select('property.*, property_types.*, locations.*')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type')
        ->join('locations', 'locations.location_id = property.prop_location')
        ->where('property.prop_developer', $builder_id)      // Featured properties only
        ->where('property.prop_active_status', 1)   // Only active properties
        ->findAll();

    // Return the view with data
    return view('builders', [
        'prop_type_data' => $data['prop_type_data'],  // Property type data
        'prop_data' => $property['prop_data']  ,      // Property data (empty array if not found)
        'builder_name' => $builder_name
    ]);
    }
    
    // to show project detail page
    public function PropertiesDetailFrnt(){
        $PropTypeModel = new PropTypeModel();
        $PropStatusModel = new PropStatusModel();
        $LocationModel = new LocationModel();
        $BuilderModel = new BuilderModel();
        $PropSpecModel = new PropSpecModel();
        $PropertyModel = new PropertyModel();
        $GalleryModel = new GalleryModel();
        $FloorModel = new FloorModel();

        $data['prop_spec_data'] = $PropSpecModel->findAll();

        // for property
        $get_link = service('uri');
        $prop_slug = $get_link->getSegment(2);
        $prop = $PropertyModel->where('prop_slug',$prop_slug)->first();
        $prop_id = $prop['prop_id'];
        $prop_name = $prop['prop_name'];
        $data['prop_name'] = $prop_name;

        $data['prop_data'] = $PropertyModel
        ->select('property.*, locations.*, builders.*, 
                  property_specifications.*, property_status.*, 
                  property_types.*')
        ->join('locations', 'locations.location_id = property.prop_location', 'left')
        ->join('builders', 'builders.builder_id = property.prop_developer', 'left')
        ->join('property_specifications', 'property_specifications.prop_specification_id = property.prop_amenities', 'left')
        ->join('property_status', 'property_status.prop_status_id = property.prop_status', 'left')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type', 'left')
        ->where('property.prop_slug', $prop_slug)
        ->first();
    


       // Fetch gallery data with join on property
        $data['gallery_data'] = $GalleryModel
        ->select('gallery.*, property.*') // select fields from both tables
        ->join('property', 'property.prop_id = gallery.property_id')
        ->where('gallery.property_id', $prop_id)
        ->findAll(); // use findAll to get all gallery entries

        // Fetch floor data with join on property
        $data['floor_data'] = $FloorModel
        ->select('floor_plan.*, property.*')
        ->join('property', 'property.prop_id = floor_plan.property_id')
        ->where('floor_plan.property_id', $prop_id)
        ->findAll();

        
        // for header
        $data['prop_type_data'] = $PropTypeModel->findAll();

        return view('detail',$data);

    }

    // for searched property
    public function SearchedProperty() {
        $PropTypeModel = new PropTypeModel();
        $PropertyModel = new PropertyModel();
    
        $data['prop_type_data'] = $PropTypeModel->findAll();
    
        // Convert the input to lowercase
        $property_search = strtolower($this->request->getVar('property_search'));
    
        // Perform a LIKE search, also making sure prop_name is compared in lowercase
        $PropertyModel->select('property.*, locations.*, builders.*, property_types.*')
        ->join('locations', 'locations.location_id = property.prop_location')
        ->join('builders', 'builders.builder_id = property.prop_developer')
        ->join('property_types', 'property_types.prop_type_id = property.prop_type')
        ->like('LOWER(property.prop_name)', $property_search)
        ->where('property.prop_active_status', 1);
        $data['prop_search_data'] = $PropertyModel->findAll();
    
        // Return view or data depending on your controller setup
        return view('search', $data);
    }
    



























}
