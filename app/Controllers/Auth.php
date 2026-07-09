<?php

namespace App\Controllers;

use App\Models\ModelPengguna;
use App\Models\ModelCarOwners;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $model;

    public function __construct()
    {
        $this->model = new ModelPengguna();
        helper(['form', 'url', 'session', 'text']);
    }

    // ===============================
    // Registration
    // ===============================
    public function register()
    {
        return view('Auth/register');
    }

    public function store()
    {
        $validationRules = [
            'fullname'     => 'required|min_length[3]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]', // ✅ FIX
            'contact'      => 'required|numeric',
            'password'     => 'required|min_length[6]',
            'pass_confirm' => 'required|matches[password]',
            'userlevel'    => 'required|in_list[renter,car owner]',
            'image'        => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (!$this->validate($validationRules)) {
            return view('Auth/register', [
                'validation' => $this->validator
            ]);
        }

        // Image upload
        $image = $this->request->getFile('image');
        $imageName = null;

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/profiles', $imageName);
        }

        // ===============================
        // Save to USERS table (FIXED)
        // ===============================
        $this->model->insert([
            'fullname'  => $this->request->getPost('fullname'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'), // ✅ REQUIRED
            'contact'   => $this->request->getPost('contact'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'userlevel' => $this->request->getPost('userlevel'),
            'image'     => $imageName,
        ]);

        // ===============================
        // If CAR OWNER → insert car_owners
        // ===============================
        if ($this->request->getPost('userlevel') === 'car owner') {
            $carOwnerModel = new ModelCarOwners();

            $carOwnerModel->insert([
                'ownid'           => 'OWN' . random_string('numeric', 4),
                'fullname'        => $this->request->getPost('fullname'),
                'username'        => $this->request->getPost('username'),
                'contact'         => $this->request->getPost('contact'),
                'email'           => $this->request->getPost('email'),
                'password'        => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'profile_picture' => $imageName,
                'userlevel'       => 'car owner'
            ]);
        }

        return redirect()->to('/login')->with('success', 'Account registered successfully!');
    }

    // ===============================
    // Login / Logout
    // ===============================
    public function login()
    {
        return view('Auth/login');
    }

    public function authenticate()
    {
        $session    = session();
        $identifier = $this->request->getPost('user'); // This now catches username OR email
        $password   = $this->request->getPost('p');

        // CHANGED: Search database records where username matches OR email matches
        $user = $this->model->where('username', $identifier)
                            ->orWhere('email', $identifier)
                            ->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid username/email or password.');
        }

        $sessionData = [
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'userlevel'  => $user['userlevel'],
            'isLoggedIn' => true,
        ];

        if ($user['userlevel'] === 'car owner') {
            $carOwnerModel = new ModelCarOwners();
            $carOwner = $carOwnerModel->where('username', $user['username'])->first();

            if ($carOwner) {
                $sessionData['car_owner_id'] = $carOwner['id'];
            }
        }

        $session->set($sessionData);

        return match ($user['userlevel']) {
            'admin'     => redirect()->to('/admin/dashboard'),
            'renter'    => redirect()->to('/renter/dashboard'),
            'car owner' => redirect()->to('/car-owner/dashboard'),
            default     => redirect()->to('/')->with('error', 'Unknown role'),
        };
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('message', 'You have been logged out.');
    }
    // =======================================================
    // PASSWORD RESET METHODS
    // =======================================================

    public function forgotPassword()
    {
        return view('Auth/forgot_password');
    }

    public function sendResetLink()
    {
        $identifier = $this->request->getPost('user_identifier');

        // Locate user records across either email OR username fields
        $user = $this->model->where('email', $identifier)
                            ->orWhere('username', $identifier)
                            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'No account found with that username or email.');
        }

        // Generate a cryptographically secure token valid for 1 hour
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->model->update($user['id'], [
            'reset_token' => $token,
            'reset_expires_at' => $expiry
        ]);

        $resetLink = base_url('reset-password?token=' . $token);

        // Dispatch notification email
        $email = \Config\Services::email();
        $email->setTo($user['email']);
        $email->setSubject('Password Reset Request - Drive N Rent');
        $email->setMessage("Hi " . $user['fullname'] . ",\r\n\r\nYou requested a password reset. Click the link below to change your credentials:\r\n\r\n" . $resetLink . "\r\n\r\nThis link will expire in 1 hour.");

        if ($email->send()) {
            return redirect()->back()->with('success', 'A password reset link has been dispatched to your email address.');
        } else {
            // Development Fallback if Email SMTP options aren't fully configured yet in Config/Email.php
            return redirect()->back()->with('error', 'Failed to dispatch email automatically. Use this debug link: <a href="'.$resetLink.'">Reset Password Link</a>');
        }
    }

    public function resetPassword()
    {
        $token = $this->request->getGet('token');

        if (!$token) {
            return redirect()->to('/login')->with('error', 'Missing verification token.');
        }

        // Validate token integrity and expiration criteria
        $user = $this->model->where('reset_token', $token)
                            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
                            ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')->with('error', 'The reset token is invalid or has expired.');
        }

        return view('Auth/reset_password', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        
        $validationRules = [
            'password'     => 'required|min_length[6]',
            'pass_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->with('error', 'Passwords must be at least 6 characters and match identically.');
        }

        $user = $this->model->where('reset_token', $token)
                            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
                            ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')->with('error', 'Session expired. Please request a new link.');
        }

        $newHashedPassword = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        // 1. Update master table tracking record
        $this->model->update($user['id'], [
            'password'         => $newHashedPassword,
            'reset_token'      => null,
            'reset_expires_at' => null
        ]);

        // 2. Cross-update the sub-table if the updated user is a car owner
        if ($user['userlevel'] === 'car owner') {
            $carOwnerModel = new \App\Models\ModelCarOwners();
            
            // Sync via matching username column variant
            $carOwner = $carOwnerModel->where('username', $user['username'])->first();
            if ($carOwner) {
                $carOwnerModel->update($carOwner['id'], [
                    'password' => $newHashedPassword
                ]);
            }
        }

        return redirect()->to('/login')->with('success', 'Password updated successfully! You can now log in.');
    }
}
