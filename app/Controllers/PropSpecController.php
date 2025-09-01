<?php

namespace App\Controllers;
use App\Models\PropSpecModel;

class PropSpecController extends BaseController
{
    // to show form
public function index(){
    return view('admin/manage-prop-spec/add-prop-spec');
}
// to insret function
public function AddPropSpecFunction(){
    $PropSpecModel = new PropSpecModel();

    $prop_specification_slug = $this->request->getVar('prop_specification_slug');
    $existingProp_spec = $PropSpecModel->where('prop_specification_slug', $prop_specification_slug)->first();

    if ($existingProp_spec) {
        die('Slug already exists, please use a different slug.');
    }
    
    $prop_specification_img = $this->request->getFile('prop_specification_img');
    if($prop_specification_img->isValid()){
        $randomName = $prop_specification_img->getRandomName();
        $upload_path = 'public/admin/uploads/property-spec-upload/';
        $prop_specification_img->move($upload_path,$randomName);
        $prop_specification_img_name = $upload_path.$randomName;
    }

    $data = [
        'prop_specification_name' => $this->request->getVar('prop_specification_name'),
        'prop_specification_slug' => $this->request->getVar('prop_specification_slug'),
        'prop_specification_img' => $prop_specification_img_name,
    ];

    $PropSpecModel->save($data);

    return redirect()->to('admin/manage-prop-spec/prop-spec-list');
}
// to show prop spec list
public function PropSpecList(){
    $PropSpecModel = new PropSpecModel();
    $PropSpec['prop_spec_data'] = $PropSpecModel->findAll();
    return view('admin/manage-prop-spec/prop-spec-list',$PropSpec);
}
// to delete prop spec
public function DeletePropSpecFunction(){
    $PropSpecModel = new PropSpecModel();
    $prop_specification_id = $this->request->getVar('prop_specification_id');
    $PropSpecModel->delete(['prop_specification_id',$prop_specification_id]);
    return redirect()->to('admin/manage-prop-spec/prop-spec-list');
}
// to show update form 
public function PropSpecEditShow(){
    $PropSpecModel = new PropSpecModel();
    $get_link = service('uri');
    $prop_specification_id = $get_link->getSegment(4);
    $PropSpec = $PropSpecModel->where('prop_specification_id',$prop_specification_id)->first();

    $data = [
        'prop_specification_id' => $PropSpec['prop_specification_id'],
        'prop_specification_name' => $PropSpec['prop_specification_name'],
        'prop_specification_slug' => $PropSpec['prop_specification_slug'],
        'prop_specification_img' => $PropSpec['prop_specification_img'],
    ];

    return view('admin/manage-prop-spec/edit-prop-spec',$data);

}

// edit prop spec
public function EditPropSpecFunction(){
    $PropSpecModel = new PropSpecModel();
    $prop_specification_id = $this->request->getVar('prop_specification_id');
    $prop_specification_img = $this->request->getFile('prop_specification_img');

    if(!empty('prop_specification_img') && $prop_specification_img->isValid() ){
        $randomName = $prop_specification_img->getRandomName();
        $upload_path = 'public/admin/uploads/property-spec-upload/';
        $prop_specification_img->move($upload_path,$randomName);
        $prop_specification_img_name = $upload_path.$randomName;
    }else{
        $prop_specification_img_name = $this->request->getVar('prop_specification_img_hidden');
    }

    $data = [
        'prop_specification_name' => $this->request->getVar('prop_specification_name'),
        'prop_specification_slug' => $this->request->getVar('prop_specification_slug'),
        'prop_specification_img' => $prop_specification_img_name,
    ];

    $PropSpecModel->update($prop_specification_id,$data);

    return redirect()->to('admin/manage-prop-spec/prop-spec-list');

} 





}