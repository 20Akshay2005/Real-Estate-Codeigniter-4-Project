<?php

namespace App\Controllers;
use App\Models\BlogModel;

class BlogController extends BaseController
{
    // to show add blog form
    public function index(){
        return view('admin/manage-blog/add-blog');
    }
// to add blog function
public function AddBlogFunction(){
    $BlogModel = new BlogModel();
    $blog_img =  $this->request->getFile('blog_img');
    if($blog_img->isValid()){
        $blog_img_random_name = $blog_img->getRandomName();
        $blog_img_upload_path = "public/admin/uploads/blog-upload/";
        $blog_img->move($blog_img_upload_path,$blog_img_random_name);
        $blog_img_name = $blog_img_upload_path.$blog_img_random_name;
    }

    $data = [
        'blog_name' => $this->request->getVar('blog_name'),
        'blog_slug' => $this->request->getVar('blog_slug'),
        'blog_img' => $blog_img_name,
        'blog_short_desc' => $this->request->getVar('blog_short_desc'),
        'blog_desc' => $this->request->getVar('blog_desc'),
        'blog_meta_title' => $this->request->getVar('blog_meta_title'),
        'blog_meta_keyword' => $this->request->getVar('blog_meta_keyword'),
        'blog_meta_desc' => $this->request->getVar('blog_meta_desc'),
    ];

    $BlogModel->save($data);

    return redirect()->to('admin/manage-blog/blog-list');
}

// to show blog list
public function BlogListShow(){
    $BlogModel = new BlogModel();
    $blog['blog_data'] = $BlogModel->findAll();

    return view('admin/manage-blog/blog-list',$blog);

}

// to delete  blog
public function DeleteBlogFunction(){
    $BlogModel = new BlogModel();
    $blog_id = $this->request->getVar('blog_id');
    $BlogModel->delete(['blog_id',$blog_id]);

    return redirect()->to('admin/manage-blog/blog-list');
}

// to show blog edit form 
public function BlogEditShow(){
    $BlogModel = new BlogModel();
    $get_link = service('uri');
    $blog_id = $get_link->getSegment(4);

    $blog = $BlogModel->where('blog_id',$blog_id)->first();

    $data = [
        'blog_id' => $blog['blog_id'],
        'blog_name' => $blog['blog_name'],
        'blog_slug' => $blog['blog_slug'],
        'blog_img' => $blog['blog_img'],
        'blog_short_desc' => $blog['blog_short_desc'],
        'blog_desc' => $blog['blog_desc'],
        'blog_meta_title' => $blog['blog_meta_title'],
        'blog_meta_keyword' => $blog['blog_meta_keyword'],
        'blog_meta_desc' => $blog['blog_meta_desc'],
    ];

    return view('admin/manage-blog/blog-edit',$data);

}

// to update blog function
public function UpdateBlogFunction(){
    $BlogModel = new BlogModel();
    $blog_img =  $this->request->getFile('blog_img');
    $blog_id = $this->request->getVar('blog_id');

    if(isset($blog_img) && $blog_img->isValid()){
        $blog_img_random_name = $blog_img->getRandomName();
        $blog_img_upload_path = "public/admin/uploads/blog-upload/";
        $blog_img->move($blog_img_upload_path,$blog_img_random_name);
        $blog_img_name = $blog_img_upload_path.$blog_img_random_name;
    }else{
        $blog_img_name = $this->request->getVar('blog_img_hidden');
    }

    $data = [
        'blog_name' => $this->request->getVar('blog_name'),
        'blog_slug' => $this->request->getVar('blog_slug'),
        'blog_img' => $blog_img_name,
        'blog_short_desc' => $this->request->getVar('blog_short_desc'),
        'blog_desc' => $this->request->getVar('blog_desc'),
        'blog_meta_title' => $this->request->getVar('blog_meta_title'),
        'blog_meta_keyword' => $this->request->getVar('blog_meta_keyword'),
        'blog_meta_desc' => $this->request->getVar('blog_meta_desc'),
    ];

    $BlogModel->update($blog_id,$data);

    return redirect()->to('admin/manage-blog/blog-list');

}

}


?>