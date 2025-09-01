<?php

namespace App\Controllers;
use App\Models\LocationModel;

class LocationController extends BaseController
{
    // to show add form 
    public function index()
    {
        return view('admin/manage-location/create_location');
    }
    // ṭo insert location
    public function AddLocationFunction(){
        $LocationModel = new LocationModel();

        $location_slug = $this->request->getVar('location_slug');
        $existingLocation = $LocationModel->where('location_slug', $location_slug)->first();

        if ($existingLocation) {
            die('Slug already exists, please use a different slug.');
        }

        $data = [
            'location_name'=>$this->request->getVar('location_name'),
            'location_slug'=>$this->request->getVar('location_slug'),
        ];

        $LocationModel->save($data);

        return redirect()->to('admin/manage-location/location-list');
    }
    // location list
    public function LocationList(){
        $LocationModel = new LocationModel();
        $location['location_data'] = $LocationModel->findAll();
        return view('admin/manage-location/location-list',$location);
    }
    // location delete
    public function LocationDelete(){
        $LocationModel = new LocationModel();
        $location_id = $this->request->getVar('location_id');
        $LocationModel->delete(['location_id',$location_id]);

        return redirect()->to('admin/manage-location/location-list');
    } 
    // location edit show
    public function LocationEditShow(){
        $LocationModel = new LocationModel();
        $get_link = service('uri');
        $location_id = $get_link->getSegment(4);
        $location = $LocationModel->where('location_id',$location_id)->first();
        $data = [
            'location_id'=>$location['location_id'],
            'location_name'=>$location['location_name'],
            'location_slug'=>$location['location_slug'],
        ];

        return view('admin/manage-location/location-edit',$data);
    }
    // locationedit 
    public function LocationEdit(){
        $LocationModel = new LocationModel();
        $get_link = service('uri');
        $location_id = $get_link->getSegment(3);    

        $data = [
            'location_name'=>$this->request->getVar('location_name'),
            'location_slug'=>$this->request->getVar('location_slug'),
        ];

        $LocationModel->update($location_id,$data);

        return redirect()->to('admin/manage-location/location-list');

    }
}



























?>