<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelPengguna;

class RegisterController extends BaseController
{
    protected $penggunaModel;
    protected $session;

    public function __construct()
    {
        // Link to your Model which connects to the 'users' table
        $this->penggunaModel = new ModelPengguna();
        $this->session = \Config\Services::session();
    }

    /**
     * Display the Register View
     */
    public function index()
    {
        // Redirect if already logged in
        if ($this->session->has('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('Auth/register', [
            'validation' => \Config\Services::validation()
        ]);
    }

    /**
     * Handle the Registration Submission
     */
    public function store()
    {
        // 1. Validation Rules (Matches your DB structure)
        $rules = [
            'fullname'     => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]', // Link check for email
            'contact'      => 'required|min_length[10]',
            'password'     => 'required|min_length[8]',
            'pass_confirm' => 'required|matches[password]',
            'userlevel'    => 'required|in_list[renter,car owner]',
            'image'        => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ];

        // 2. If Validation Fails
        if (!$this->validate($rules)) {
            // This triggers the "Not Successful" popup on the register page
            return redirect()->back()->withInput()->with('error', 'Registration Failed. Please check your details.');
        }

        // 3. Handle Profile Image Upload
        $file = $this->request->getFile('image');
        $fileName = 'default.png'; // Fallback name

        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            // Moves file to public/uploads/profiles/
            $file->move(FCPATH . 'uploads/profiles', $fileName);
        }

        // 4. Prepare Data for Database
        $data = [
            'fullname'  => $this->request->getPost('fullname'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'), // Linking email field
            'contact'   => $this->request->getPost('contact'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'userlevel' => $this->request->getPost('userlevel'),
            'image'     => $fileName,
        ];

        // 5. Insert into Database and Trigger Popup
        if ($this->penggunaModel->insert($data)) {
            // This triggers the "Success" popup on the login page
            return redirect()->to(base_url('login'))->with('success', 'Register Successfully! You can now log in.');
        } else {
            // Clean up uploaded image if DB insert fails
            if ($fileName !== 'default.png' && file_exists(FCPATH . 'uploads/profiles/' . $fileName)) {
                unlink(FCPATH . 'uploads/profiles/' . $fileName);
            }
            return redirect()->back()->withInput()->with('error', 'Database Error. Please try again.');
        }
    }
}