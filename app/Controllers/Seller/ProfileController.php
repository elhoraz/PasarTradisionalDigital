<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\SellerModel;

class ProfileController extends BaseController
{
    protected $sellerModel;

    public function __construct()
    {
        $this->sellerModel = new SellerModel();
    }

    public function index()
    {
        $id_seller = session()->get('id_seller');
        $seller    = $this->sellerModel->getSellerWithUser($id_seller);

        $data = [
            'title'  => 'Profil & Pengaturan Toko',
            'seller' => $seller,
        ];

        return view('seller/profile', $data);
    }

    public function update()
    {
        $id_seller = session()->get('id_seller');
        
        $rules = [
            'nama_toko'      => 'required|max_length[100]',
            'nama_bank'      => 'permit_empty|max_length[50]',
            'nomor_rekening' => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'nama_toko'      => $this->request->getPost('nama_toko'),
            'alamat_toko'    => $this->request->getPost('alamat_toko'),
            'nama_bank'      => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
        ];

        // Handle QRIS Image
        $qrisImage = $this->request->getFile('qris_image');
        if ($qrisImage && $qrisImage->isValid() && !$qrisImage->hasMoved()) {
            $newName = $qrisImage->getRandomName();
            $qrisImage->move(WRITEPATH . 'uploads/qris', $newName);
            $updateData['qris_image'] = $newName;
        }

        // Handle Foto Toko
        $fotoToko = $this->request->getFile('foto_toko');
        if ($fotoToko && $fotoToko->isValid() && !$fotoToko->hasMoved()) {
            $newName = $fotoToko->getRandomName();
            $fotoToko->move(WRITEPATH . 'uploads/toko', $newName);
            $updateData['foto_toko'] = $newName;
        }

        $this->sellerModel->update($id_seller, $updateData);

        return redirect()->to('/seller/profile')->with('success', 'Profil toko berhasil diperbarui.');
    }
}
