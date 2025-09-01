<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');   

// =============================   Admin Panel and Backend Code  ==============================

// Show Dashbord pages of amdin panel 
$routes->get('admin/index','AdminController::index');
// show login page of admin panel
$routes->get('admin/','AdminController::AuthLogin');
// route for admin login function
$routes->match(['post'],'admin/admin-login-function','AdminController::AdminLoginFunction');
// route for admin logout function
$routes->get('admin/logout','AdminController::AdminLogoutFunction');



// Routes for builders in admin panel
$routes->get('admin/manage-builder/add-builder','BuilderController::index');
// route for builder save in database
$routes->match(['post'],'admin/add-builder-function','BuilderController::AddBuilderFunction');
// route for builder list
$routes->get('admin/manage-builder/builder-list','BuilderController::BuilderList');
// route for builder delete
$routes->match(['post'],'admin/DeleteBuilderFunction','BuilderController::BuilderDelete');
// route for builder edit page show
$routes->get('admin/manage-builder/builder-edit/(:any)','BuilderController::BuilderEditShow/$1');
// route for update bulder
$routes->match(['post'],'admin/update-builder-function/(:any)','BuilderController::BuilderUpdateFunction');

// ===================  routes for location in admin panel  ==================
// to show add form 
$routes->get('admin/manage-location/create-location','LocationController::index');
// to insert loction
$routes->match(['post'],'admin/AddBuilderFunction','LocationController::AddLocationFunction');
// location list
$routes->get('admin/manage-location/location-list','LocationController::LocationList');
// location delete 
$routes->match(['post'],'admin/locationDelete','LocationController::LocationDelete');
// to show location edit page
$routes->get('admin/manage-location/location-edit/(:any)','LocationController::LocationEditShow/$1');
// to edit location
$routes->match(['post'],'admin/Editlocation/(:any)','LocationController::LocationEdit');

// ========================       ptoperty type       ======================
// show create prop type from
$routes->get('admin/manage-prop-type/create-prop-type','PropTypeController::index');
// insert prop type
$routes->match(['post'],'admin/add-prop-type-function','PropTypeController::AddPropTypeFunction');
// prop type lisr
$routes->get('admin/manage-prop-type/prop-type-list','PropTypeController::PropTypeList');
// to delete prop tyoe
$routes->match(['post'],'admin/propTypeDelete','PropTypeController::PropTypeDelete');
// prop type edit form show
$routes->get('admin/manage-prop-type/prop-type-edit/(:any)','PropTypeController::PropTypeEditShow/$1');
// ptop type edit function
$routes->match(['post'],'admin/prop-type-Edit-Function','PropTypeController::PropTypeEditFunction');

// ======================     property status     ========================
// to show add prop status form
$routes->get('admin/manage-prop-status/add-prop-status','PropStatusController::index');
// to insert in database
$routes->match(['post'],'admin/add-prop-status-function','PropStatusController::AddPropStatusFunction');
// to sjow prop status list
$routes->get('admin/manage-prop-status/prop-status-list','PropStatusController::PropStatusList');
// to delete prop status
$routes->match(['post'],'admin/prop-status-delete-function','PropStatusController::PropStatusDelete');
// porp status edit from shwo
$routes->get('admin/manage-prop-status/edit-prop-status/(:any)','PropStatusController::PropStatusEditShow/$1');
// to update prop status
$routes->match(['post'],'admin/add-prop-status-edit-function','PropStatusController::PropStatusEditFunction');

// =====================    Propperty Specifiacation     =======================
// to shoe add form
$routes->get('admin/manage-prop-spec/add-prop-spec','PropSpecController::index');
// to insert data in db 
$routes->match(['post'],'admin/add-prop-spec-function','PropSpecController::AddPropSpecFunction');
// to show prop spec list
$routes->get('admin/manage-prop-spec/prop-spec-list','PropSpecController::PropSpecList');
// to delete 
$routes->match(['post'],'admin/prop-spec-delete-function','PropSpecController::DeletePropSpecFunction');
// to shoe prop spec upfdate form 
$routes->get('admin/manage-prop-spec/edit-prop-spec/(:any)','PropSpecController::PropSpecEditShow/$1');
// edit prop spec function
$routes->match(['post'],'admin/edit-prop-spec-function','PropSpecController::EditPropSpecFunction');


//  =====================  Main Property Routes   =============================
// to show add property from
$routes->get('admin/manage-property/add-property','PropertyController::index');
// to insert data into databse
$routes->match(['post'],'admin/add-property-function','PropertyController::AddPropertyFunction');
// to shoe property list
$routes->get('admin/manage-property/property-list','PropertyController::PropertyList');
// delete property
$routes->match(['post'],'admin/delete-property-function','PropertyController::DeletePropertyFunction');
// to show edit form 
$routes->get('admin/manage-property/property-edit/(:any)','PropertyController::EditPropertyShow/$1');
// to edit porperty
$routes->match(['post'],'admin/edit-property-function','PropertyController::EditPropertyFunction');
// to show gallry list page 
$routes->get('admin/manage-property/gallery/(:any)','PropertyController::PropertyGalleryShow/$1');
// to deleete galleryimage 
$routes->match(['post'],'admin/delete-property-gallery','PropertyController::DeletePropertyGallery');
// to add property gallry image
$routes->match(['post'],'admin/add-property-gallery-function','PropertyController::AddPropertyGallery');
// to shoe floor list page 
$routes->get('admin/manage-property/property-floor/(:any)','PropertyController::PropertyFloorShow/$1');
// to delete property floor
$routes->match(['post'],'admin/delete-property-floor','PropertyController::DeletePopertyFloor');
// to Add Property Flooe
$routes->match(['post'],'admin/add-property-floor-function','PropertyController::AddPropertyFloor');
// route for property active status
$routes->match(['post'],'admin/property-active-status-function','PropertyController::PropertyActiveFunction');

//  ===================== Manage Admin BLog  =========================
// to shoe add blog form 
$routes->get('admin/manage-blog/add-blog','BlogController::index');
// to add blog function
$routes->match(['post'],'admin/add-blog-function','BlogController::AddBlogFunction');
// to shoe blog list
$routes->get('admin/manage-blog/blog-list','BlogController::BlogListShow');
// to delete blog
$routes->match(['post'],'admin/delete-blog-function','BlogController::DeleteBlogFunction');
// to show blog edit form
$routes->get('admin/manage-blog/blog-edit/(:any)','BlogController::BlogEditShow/$1');
// to update bllog
$routes->match(['post'],'admin/edit-blog-function','BlogController::UpdateBlogFunction');

// =======================  Manage Testimoanials   ======================

// to shoe add testimonial form 
$routes->get('admin/manage-testimonial/add-testimonial','TestimonialController::index');
// to add testimonial function
$routes->match(['post'],'admin/add-testimonial-function','TestimonialController::AddTestimonialFunction');
// testimonail list
$routes->get('admin/manage-testimonial/testimonial-list','TestimonialController::TestimonilList');
// to delete testimonial
$routes->match(['post'],'admin/delete-testimonial-function','TestimonialController::DeleteTestimonialFunction');
// to show edit testimonail form 
$routes->get('admin/manage-testimonial/edit-testimonial/(:any)','TestimonialController::TestimonialEditFormShow/$1');
// to update testimonial
$routes->match(['post'],'admin/update-testimonial-function','TestimonialController::UpdateTestimonialFunction');



// ============================== ====== Website Front-End Routes   ==============================================

// for header
$routes->get('header','Home::header');
// for footer
$routes->get('footer','Home::footer');
// for footer
$routes->get('index','Home::index');
// for footer
$routes->get('about','Home::AboutShow');
// contact
$routes->get('contact','Home::ContactShow');
// blog list page
$routes->get('blogs','Home::BlogPageShow');
// blog detail
$routes->get('blog/(:any)','Home::BlogDetailFrnt/$1');
// proprties according to type
$routes->get('projects/(:any)','Home::ProjectsAccType/$1');
// to show properties of builders
$routes->get('builders/(:any)','Home::ProjectAccBuilder/$1');
// to show properties details page
$routes->get('properties/(:any)','Home::PropertiesDetailFrnt/$1');
// for searched property
$routes->match(['post'],'search','Home::SearchedProperty');








