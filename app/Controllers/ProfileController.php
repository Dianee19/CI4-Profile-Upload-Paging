<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        // TASK 03: Paginate User List (5 users per page)
        $data = [
            'users'  => $userModel->paginate(5),
            'pager'  => $userModel->pager,
        ];

        return view('profile_view', $data);
    }

    public function upload()
    {
        
        $validationRule = [
            'name' => 'required|min_length[3]',
            'avatar' => [
                'rules' => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png]|max_size[avatar,2048]',
                'label' => 'Profile Picture'
            ]
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

       
        $file = $this->request->getFile('avatar');

        if ($file->isValid() && !$file->hasMoved()) {
            // Mag-gegenerate ng random secure file name
            $newName = $file->getRandomName();

            
            $file->move(ROOTPATH . 'public/uploads', $newName);

            
            $userModel = new UserModel();
            $userModel->save([
                'name'   => $this->request->getPost('name'),
                'avatar' => $newName
            ]);

            return redirect()->to('profile')->with('success', 'Profile created successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload image.');
    }
}