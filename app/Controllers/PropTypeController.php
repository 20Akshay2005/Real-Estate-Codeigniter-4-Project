<?php

namespace App\Controllers;
use App\Models\PropTypeModel;

class PropTypeController extends BaseController
{
// to show add propt ype form
public function index(){
  return  view('admin/manage-prop-type/create-prop-type');
}
// to insert prop type
public function AddPropTypeFunction(){
    $PropTypeModel = new PropTypeModel();
    
    $prop_type_slug = $this->request->getVar('prop_type_slug');
    $existingProp_type = $PropTypeModel->where('prop_type_slug', $prop_type_slug)->first();

    if ($existingProp_type) {
        die('Slug already exists, please use a different slug.');
    }

    $data = [
        'prop_type_name'=>$this->request->getVar('prop_type_name'),
        'prop_type_slug'=>$this->request->getVar('prop_type_slug'),
    ];
    
    $PropTypeModel->save($data);
    return redirect()->to('admin/manage-prop-type/prop-type-list');
}
// prop type list
public function PropTypeList(){
  $PropTypeModel = new PropTypeModel();
  $prop_type['prop_type_data'] = $PropTypeModel->findAll();
  return view('admin/manage-prop-type/prop-type-list',$prop_type);

}
// prop type delete
public function PropTypeDelete(){
  $PropTypeModel = new PropTypeModel();
  $prop_type_id = $this->request->getVar('prop_type_id');
  $PropTypeModel->delete(['prop_type_id',$prop_type_id]);
  return redirect()->to('admin/manage-prop-type/prop-type-list');
}
// prop type edit show
public function PropTypeEditShow(){
  $PropTypeModel = new PropTypeModel();
  $get_link = service('uri');
  $prop_type_id = $get_link->getSegment(4);
  $prop_type = $PropTypeModel->where('prop_type_id',$prop_type_id)->first();

  $data = [
    'prop_type_id' => $prop_type['prop_type_id'],
    'prop_type_name' => $prop_type['prop_type_name'],
    'prop_type_slug' => $prop_type['prop_type_slug'],
  ];

  return view('admin/manage-prop-type/prop-type-edit',$data);

}
// ptop type edit function
public function PropTypeEditFunction(){
  $PropTypeModel = new PropTypeModel();
  $prop_type_id = $this->request->getVar('prop_type_id');
  $data = [
    'prop_type_name' => $this->request->getVar('prop_type_name'),
    'prop_type_slug' => $this->request->getVar('prop_type_slug'),
  ];

  $PropTypeModel->update($prop_type_id,$data);

  return redirect()->to('admin/manage-prop-type/prop-type-list');

}



  






}