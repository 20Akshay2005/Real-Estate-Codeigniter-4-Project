<?php

namespace App\Controllers;
use App\Models\BuilderModel;

class BuilderController extends BaseController
{
    // show add builder page 
    public function index()
    {
        return view('admin/manage-builder/add-builder');
    }
    // Add Builder function script 
    public function AddBuilderFunction()
    {
        $BuilderModel = new BuilderModel();

        $builder_slug = $this->request->getVar('builder_slug');
        $existingBuilder = $BuilderModel->where('builder_slug', $builder_slug)->first();

        if ($existingBuilder) {
            die('Slug already exists, please use a different slug.');
        }
        
        
        $builder_img = $this->request->getFile('builder_img');

        if($builder_img->isValid() ){
            $randomName = $builder_img->getRandomName();
            $uploadPath = 'public/admin/uploads/builder-uploads/';
            $builder_img->move($uploadPath, $randomName);

            $builder_img_name = $uploadPath . $randomName;
        }

        $data = [
            'builder_name' => $this->request->getVar('builder_name'),
            'builder_slug' => $this->request->getVar('builder_slug'),
            'builder_img' => $builder_img_name,
            'builder_meta_title' => $this->request->getVar('builder_meta_title'),
            'builder_meta_desc' => $this->request->getVar('builder_meta_desc'),
        ];

        $BuilderModel->save($data);

        return redirect()->to('admin/manage-builder/builder-list');
    }

    // list builder
    public function BuilderList()
    {
        $BuilderModel = new BuilderModel();
        $builder['builder_data'] = $BuilderModel->findAll();

        return view('admin/manage-builder/builder-list',$builder);
    }
    // delete buildr
    public function BuilderDelete()
    {
        $BuilderModel = new BuilderModel();
        $builder_id = $this->request->getVar('builder_id');
        $BuilderModel->delete(['builder_id'=>$builder_id]);
        return redirect()->to('admin/manage-builder/builder-list');
    }
    // builder edit from show
    public function BuilderEditShow()
    {
        $BuilderModel = new BuilderModel();
        $getlink = service('uri');
        $builder_id = $getlink->getSegment(4);
        $builder = $BuilderModel->where('builder_id',$builder_id)->first();
        $data = [
            'builder_id' => $builder['builder_id'],
            'builder_name' => $builder['builder_name'],
            'builder_slug' => $builder['builder_slug'],
            'builder_img' => $builder['builder_img'],
            'builder_meta_title' => $builder['builder_meta_title'],
            'builder_meta_desc' => $builder['builder_meta_desc'],
        ];
        return view('admin/manage-builder/builder-edit',$data);
    }
    // builder update function
    public function BuilderUpdateFunction()
{
    $BuilderModel = new BuilderModel();
    $getlink = service('uri');
    $builder_id = $getlink->getSegment(3);

    $builder_img = $this->request->getFile('builder_img');

    if ($builder_img && $builder_img->getError() === UPLOAD_ERR_OK) {
        $randomName = $builder_img->getRandomName();
        $uploadPath = 'public/admin/uploads/builder-uploads/';
        $builder_img->move($uploadPath, $randomName);

        $builder_img_name = $uploadPath . $randomName;
    } else {
        // No new image uploaded, use the existing one from hidden input
        $builder_img_name = $this->request->getVar('builder_img_hidden');
    }

    $data = [
        'builder_name' => $this->request->getVar('builder_name'),
        'builder_slug' => $this->request->getVar('builder_slug'),
        'builder_img' => $builder_img_name,
        'builder_meta_title' => $this->request->getVar('builder_meta_title'),
        'builder_meta_desc' => $this->request->getVar('builder_meta_desc'),
    ];

    $BuilderModel->update($builder_id, $data);

    return redirect()->to('admin/manage-builder/builder-list');
}

}






?>