<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SellerModel;
use App\Models\BuyerModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $sellerModel;
    protected $buyerModel;

    public function __construct()
    {
        $this->userModel   = new UserModel();
        $this->sellerModel = new SellerModel();
        $this->buyerModel  = new BuyerModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->getByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak ditemukan.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        // Set session
        $sessionData = [
            'id_user'    => $user['id_user'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'no_hp'      => $user['no_hp'],
            'alamat'     => $user['alamat'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];

        // Add role-specific IDs
        if ($user['role'] === 'pedagang') {
            $seller = $this->sellerModel->getByUserId($user['id_user']);
            if ($seller) {
                $sessionData['id_seller']          = $seller['id_seller'];
                $sessionData['status_verifikasi']   = $seller['status_verifikasi'];
            }
        } elseif ($user['role'] === 'pembeli') {
            $buyer = $this->buyerModel->getByUserId($user['id_user']);
            if ($buyer) {
                $sessionData['id_buyer'] = $buyer['id_buyer'];
            }
        }

        session()->set($sessionData);

        return $this->redirectByRole($user['role']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'no_hp'            => 'permit_empty|max_length[20]',
            'alamat'           => 'permit_empty',
            'role'             => 'required|in_list[pedagang,pembeli]',
        ];

        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok.',
            ],
            'role' => [
                'required' => 'Pilih peran akun.',
                'in_list'  => 'Peran tidak valid.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = $this->request->getPost('role');

        // Additional validation for seller
        if ($role === 'pedagang') {
            $sellerRules = [
                'nama_toko' => 'required|max_length[100]',
            ];
            if (!$this->validate($sellerRules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        // Create user
        $userData = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'no_hp'         => $this->request->getPost('no_hp'),
            'alamat'        => $this->request->getPost('alamat'),
            'role'          => $role,
            'tanggal_daftar' => date('Y-m-d H:i:s'),
        ];

        $this->userModel->skipValidation(true);
        $id_user = $this->userModel->insert($userData);

        if (!$id_user) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftar. Silakan coba lagi.');
        }

        // Create role-specific record
        if ($role === 'pedagang') {
            $sellerData = [
                'id_user'            => $id_user,
                'nama_toko'          => $this->request->getPost('nama_toko'),
                'alamat_toko'        => $this->request->getPost('alamat_toko'),
                'nomor_ktp'          => $this->request->getPost('nomor_ktp'),
                'status_verifikasi'  => 'pending',
            ];

            // Handle foto toko upload
            $fotoToko = $this->request->getFile('foto_toko');
            if ($fotoToko && $fotoToko->isValid() && !$fotoToko->hasMoved()) {
                $newName = $fotoToko->getRandomName();
                $fotoToko->move(WRITEPATH . 'uploads/toko', $newName);
                $sellerData['foto_toko'] = $newName;
            }

            $this->sellerModel->insert($sellerData);
        } elseif ($role === 'pembeli') {
            $buyerData = [
                'id_user'           => $id_user,
                'poin_loyalty'      => 0,
                'tanggal_bergabung' => date('Y-m-d'),
            ];
            $this->buyerModel->insert($buyerData);
        }

        return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah logout.');
    }

    private function redirectByRole(string $role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'pedagang':
                return redirect()->to('/seller/dashboard');
            case 'pembeli':
                return redirect()->to('/buyer/dashboard');
            default:
                return redirect()->to('/auth/login');
        }
    }
}
