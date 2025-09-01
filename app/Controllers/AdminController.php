<?php

namespace App\Controllers;
use App\Models\AdminModel;

class AdminController extends BaseController
{
    public function index()
    {
        return view('admin/index');
    }
    // to show Admin Panel Login Page
    public function AuthLogin()
    {
        return view('admin/auth/login');
    }
    // script to login user in session
    public function AdminLoginFunction()
    {
        $session = session();

        $AdminModel = new AdminModel();

        $admin_email = $this->request->getVar('admin_email');
        $admin_password = $this->request->getVar('admin_password');

        $data = $AdminModel->where('admin_email',$admin_email)->first();

        if($data){
            $password = $data['admin_password'];

            $authenticate_password = password_verify($admin_password,$password);

            if($authenticate_password){
                $admin_data = [
                    'admin_id' => $data['admin_id'],
                    'admin_email' => $data['admin_email'],
                    'isLoggedIn' => TRUE,
                ];
                $session->set($admin_data);

                return redirect()->to('admin/index');

            }else{
                return redirect()->to('admin/');
            }
        }
        else{
            return redirect()->to('admin/');
        }

    }
    // script for admin logout 
    public function AdminLogoutFunction()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('admin/');
    }
}
