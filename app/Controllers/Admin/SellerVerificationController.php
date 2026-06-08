<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SellerModel;

class SellerVerificationController extends BaseController
{
    protected $sellerModel;

    public function __construct()
    {
        $this->sellerModel = new SellerModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Verifikasi Pedagang',
            'sellers' => $this->sellerModel->getAllWithUser(),
        ];
        return view('admin/sellers/index', $data);
    }

    public function detail($id)
    {
        $seller = $this->sellerModel->getSellerWithUser($id);
        if (!$seller) {
            return redirect()->to('/admin/sellers')->with('error', 'Pedagang tidak ditemukan.');
        }

        $data = [
            'title'  => 'Detail Pedagang',
            'seller' => $seller,
        ];
        return view('admin/sellers/detail', $data);
    }

    public function verify($id)
    {
        $this->sellerModel->update($id, ['status_verifikasi' => 'terverifikasi']);
        return redirect()->to('/admin/sellers')->with('success', 'Pedagang berhasil diverifikasi.');
    }

    public function reject($id)
    {
        $this->sellerModel->update($id, ['status_verifikasi' => 'ditolak']);
        return redirect()->to('/admin/sellers')->with('success', 'Pedagang telah ditolak.');
    }
}
