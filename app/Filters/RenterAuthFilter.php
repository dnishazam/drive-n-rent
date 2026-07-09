<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RenterAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek jika user ADA session 'isLoggedIn'
        if (!session()->get('isLoggedIn')) {
            // Jika tiada, tendang balik ke page Login
            return redirect()->to(base_url('login'))->with('error', 'Sila login dahulu untuk akses Renter Dashboard.');
        }
        
        // Optional: Cek user level juga
        // if (session()->get('userlevel') != 'renter') {
        //      return redirect()->to(base_url('/')); 
        // }
    }

    public function after(RequestInterface $request, $ResponseInterface = null, $arguments = null)
    {
        // Tak perlu buat apa-apa selepas request
    }
}