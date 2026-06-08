<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $id_user = session()->get('id_user');
        $user = $this->userModel->find($id_user);

        return view('buyer/profile', [
            'title' => 'Informasi Akun',
            'user' => $user
        ]);
    }

    public function update()
    {
        $id_user = session()->get('id_user');
        
        $rules = [
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required'
        ];

        // If they try to update email, validate it's unique
        $email = $this->request->getPost('email');
        if ($email !== session()->get('email')) {
            $rules['email'] = 'required|valid_email|is_unique[users.email,id_user,'.$id_user.']';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Silakan periksa kembali data Anda. Mungkin email sudah digunakan.');
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ];
        
        if ($email !== session()->get('email')) {
            $data['email'] = $email;
        }

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id_user, $data);

        // Update session
        session()->set([
            'nama' => $data['nama'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat']
        ]);
        if (isset($data['email'])) {
            session()->set('email', $data['email']);
        }

        return redirect()->to('/buyer/profile')->with('success', 'Profil berhasil diperbarui!');
    }
}
