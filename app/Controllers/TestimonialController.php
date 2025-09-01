<?php

namespace App\Controllers;
use App\Models\TestimonialModel;

class TestimonialController extends BaseController{
// to show add testimonail form
public function index(){
    return view('admin/manage-testimonial/add-testimonial');
}
// to add testimonial
public function AddTestimonialFunction(){
    $TestimonialModel = new TestimonialModel();
    $test_img= $this->request->getFile('test_img');
    if($test_img->isValid()){
        $test_img_random_name = $test_img->getRandomName();
        $test_img_upload_path = "public/admin/uploads/testimonial-upload/";
        $test_img->move($test_img_upload_path,$test_img_random_name);
        $test_img_name = $test_img_upload_path.$test_img_random_name;
    }
    $data = [
        'test_name' => $this->request->getVar('test_name'),
        'test_img' => $test_img_name,
        'test_content' => $this->request->getVar('test_content'),
    ];

    $TestimonialModel->save($data);

    return redirect()->to('admin/manage-testimonial/testimonial-list');
}

// to show testimonial list
public function TestimonilList(){
    $TestimonialModel = new TestimonialModel();
    $testimonial['testimonial_data'] = $TestimonialModel->findAll();
    return view('admin/manage-testimonial/testimonial-list',$testimonial);
}
// to delete testimonial
public function DeleteTestimonialFunction(){
    $TestimonialModel = new TestimonialModel();
    $test_id = $this->request->getVar('test_id');
    $TestimonialModel->delete(['test_id',$test_id]);
    return redirect()->to('admin/manage-testimonial/testimonial-list');
}

// to show edit form 
public function TestimonialEditFormShow(){
    $TestimonialModel = new TestimonialModel();
    $get_link = service('uri');
    $test_id = $get_link->getSegment(4);
    $testimonial = $TestimonialModel->where('test_id',$test_id)->first();

    $data = [
        'test_id' => $testimonial['test_id'],
        'test_name' => $testimonial['test_name'],
        'test_img' => $testimonial['test_img'],
        'test_content' => $testimonial['test_content'],
    ];

    return view('admin/manage-testimonial/edit-testimonial',$data);

}

// to update testimonial 
public function UpdateTestimonialFunction(){
    $TestimonialModel = new TestimonialModel();
    $test_id = $this->request->getVar('test_id');
    $test_img = $this->request->getFile('test_img');

    if(isset($test_img) && $test_img->isValid()){
        $test_img_random_name = $test_img->getRandomName();
        $test_img_upload_path = "public/admin/uploads/testimonial-upload/";
        $test_img->move($test_img_upload_path,$test_img_random_name);
        $test_img_name = $test_img_upload_path.$test_img_random_name;
    }else{
        $test_img_name = $this->request->getVar('test_img_hidden');
    }
    $data = [
        'test_name' => $this->request->getVar('test_name'),
        'test_img' => $test_img_name,
        'test_content' => $this->request->getVar('test_content'),
    ];

    $TestimonialModel->update($test_id,$data);

    return redirect()->to('admin/manage-testimonial/testimonial-list');

}






















    
}


?>