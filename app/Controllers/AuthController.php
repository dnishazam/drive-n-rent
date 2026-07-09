<?php namespace App\Controllers;

use App\Models\ModelPengguna; // Ensure this correctly points to your User Model
use CodeIgniter\Controller; // Use CodeIgniter\Controller if not extending your own BaseController

class AuthController extends Controller // This controller is for Registration ONLY
{
    protected $penggunaModel;
    protected $helpers = ['form', 'url']; // 'form' helper for validation errors, 'url' for base_url()

    public function __construct()
    {
        $this->penggunaModel = new ModelPengguna();
    }

    /**
     * Handles both displaying the registration form (GET)
     * and processing the registration submission (POST).
     * Accessible via GET /register and POST /register
     */
   public function register()
{
    // If GET request, show the registration form
    if ($this->request->getMethod() === 'get') {
        $data = [
            'title' => 'Register for BusTracker',
            'validation' => \Config\Services::validation(),
        ];
        return view('register', $data);
    }

    // POST request – handle registration
    $rules = [
        'fullname' => 'required|min_length[3]|max_length[100]',
        'username' => 'required|min_length[3]|max_length[50]|is_unique[pengguna.username]',
        'contact'  => 'required|min_length[7]|max_length[20]',
        'password' => 'required|min_length[6]',
        'pass_confirm' => 'required_with[password]|matches[password]',
        'image'    => 'uploaded[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // Handle image upload
    $file = $this->request->getFile('image');
    $imageName = null;
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $imageName = $file->getRandomName();
        $uploadPath = FCPATH . 'uploads/images';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        $file->move($uploadPath, $imageName);
    }

    // Save user into 'pengguna' table
    $data = [
        'fullname'  => $this->request->getPost('fullname'),
        'username'  => $this->request->getPost('username'),
        'contact'   => $this->request->getPost('contact'),
        'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'userlevel' => 'student',
        'image'     => $imageName,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    if ($this->penggunaModel->insert($data)) {
        $insertedId = $this->penggunaModel->getInsertID(); // Get the newly created user ID

        // --- Generate renter_id ---
        $db = \Config\Database::connect();
        $lastRenter = $db->table('renters')
            ->select('renter_id')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRow();

        $lastNumber = $lastRenter ? intval(substr($lastRenter->renter_id, 3)) : 0;
        $newRenterId = 'REN' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        // Insert into 'renters' table
        $renterData = [
            'user_id'    => $insertedId,
            'renter_id'  => $newRenterId,
            'fullname'   => $this->request->getPost('fullname'),
            'phone'      => $this->request->getPost('contact'),
            'address'    => '',
            'license_id' => '',
            'profile_pic'=> $imageName ?: 'default_avatar.png',
            'header_pic' => 'profile_header.jpg',
            'license_pic'=> 'license_placeholder.jpg',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('renters')->insert($renterData);

        session()->setFlashdata('success', 'Registration successful! You can now log in.');
        return redirect()->to(base_url('login'));
    } else {
        // If user insert fails, optionally delete uploaded image
        if ($imageName && file_exists(FCPATH . 'uploads/images/' . $imageName)) {
            unlink(FCPATH . 'uploads/images/' . $imageName);
        }

        log_message('error', 'Registration failed: ' . json_encode($this->penggunaModel->errors()));
        session()->setFlashdata('error', 'Registration failed. Please try again.');
        return redirect()->back()->withInput();
    }
    
}
