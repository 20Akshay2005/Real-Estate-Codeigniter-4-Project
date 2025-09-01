<?php

namespace App\Controllers;
use App\Models\PropStatusModel;

class PropStatusController extends BaseController
{
// shoe prop status form
public function index(){
   return  view('admin/manage-prop-status/add-prop-status');
}
//to insert in database
public function AddPropStatusFunction(){
    $PropStatusModel = new PropStatusModel();

    $prop_status_slug = $this->request->getVar('prop_status_slug');
    $existingProp_status = $PropStatusModel->where('prop_status_slug', $prop_status_slug)->first();

    if ($existingProp_status) {
        die('Slug already exists, please use a different slug.');
    }
    $data = [
        'prop_status_name' => $this->request->getVar('prop_status_name'),
        'prop_status_slug' => $this->request->getVar('prop_status_slug'),
    ];
    $PropStatusModel->save($data);
     
    return redirect()->to('admin/manage-prop-status/prop-status-list');
}
// to shoe prop status list
public function PropStatusList(){
    $PropStatusModel = new PropStatusModel();
    $prop_status['prop_status_data'] = $PropStatusModel->findAll();

    return view('admin/manage-prop-status/prop-status-list',$prop_status);

}
// prop status delete
public function PropStatusDelete(){
    $PropStatusModel = new PropStatusModel();
    $prop_status_id = $this->request->getVar('prop_status_id');
    $PropStatusModel->delete(['prop_status_id',$prop_status_id]);
    
    return redirect()->to('admin/manage-prop-status/prop-status-list');

}
// prop staus edit from showe
public function PropStatusEditShow(){
    $PropStatusModel = new PropStatusModel();
    $get_link = service('uri');
    $prop_status_id = $get_link->getSegment(4);
    $prop_status = $PropStatusModel->where('prop_status_id',$prop_status_id)->first();

    $data = [
        'prop_status_id' => $prop_status['prop_status_id'],
        'prop_status_name' => $prop_status['prop_status_name'],
        'prop_status_slug' => $prop_status['prop_status_slug'],
    ];


    return view('admin/manage-prop-status/edit-prop-status',$data);

}
// edit prop satus functiom
public function PropStatusEditFunction(){
    $PropStatusModel = new PropStatusModel();
    $prop_status_id = $this->request->getVar('prop_status_id');
    $data = [
        'prop_status_name' => $this->request->getVar('prop_status_name'),
        'prop_status_slug' => $this->request->getVar('prop_status_slug'),
    ];
    $PropStatusModel->update($prop_status_id,$data);

    return redirect()->to('admin/manage-prop-status/prop-status-list');

}









}