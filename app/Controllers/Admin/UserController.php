<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SellerModel;
use App\Models\BuyerModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $sellerModel;
    protected $buyerModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->sellerModel = new SellerModel();
        $this->buyerModel = new BuyerModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Pengguna',
            'users' => $this->userModel->findAll(),
        ];
        return view('admin/users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pengguna'
        ];
        return view('admin/users/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,pedagang,pembeli]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = $this->request->getPost('role');

        $userData = [
            'nama'           => $this->request->getPost('nama'),
            'email'          => $this->request->getPost('email'),
            'password'       => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
            'role'           => $role,
            'tanggal_daftar' => date('Y-m-d H:i:s'),
        ];

        $this->userModel->skipValidation(true);
        $id_user = $this->userModel->insert($userData);

        if ($id_user) {
            // Create role-specific record if needed
            if ($role === 'pedagang') {
                $this->sellerModel->insert([
                    'id_user' => $id_user,
                    'nama_toko' => 'Toko ' . $userData['nama'],
                    'status_verifikasi' => 'pending'
                ]);
            } elseif ($role === 'pembeli') {
                $this->buyerModel->insert([
                    'id_user' => $id_user,
                    'poin_loyalty' => 0,
                    'tanggal_bergabung' => date('Y-m-d')
                ]);
            }
            return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan pengguna.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pengguna',
            'user'  => $user
        ];
        return view('admin/users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email,id_user,' . $id . ']',
            'role'  => 'required|in_list[admin,pedagang,pembeli]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'nama'   => $this->request->getPost('nama'),
            'email'  => $this->request->getPost('email'),
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'role'   => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Warning: Changing role might require handling role-specific tables (sellers/buyers)
        // For simplicity in this edit, we assume changing role is advanced and we might just update the user table.
        // It's recommended to not change role frequently, but if it happens, we just update the user.
        
        $this->userModel->skipValidation(true);
        if ($this->userModel->update($id, $userData)) {
            return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengguna.');
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        // Delete associated records manually just in case cascade is not set
        if ($user['role'] === 'pedagang') {
            $this->sellerModel->where('id_user', $id)->delete();
        } elseif ($user['role'] === 'pembeli') {
            $this->buyerModel->where('id_user', $id)->delete();
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
        }

        return redirect()->to('/admin/users')->with('error', 'Gagal menghapus pengguna.');
    }
}
