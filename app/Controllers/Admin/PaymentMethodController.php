<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentMethodModel;

class PaymentMethodController extends BaseController
{
    protected $paymentMethodModel;

    public function __construct()
    {
        $this->paymentMethodModel = new PaymentMethodModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Kelola Metode Pembayaran',
            'methods' => $this->paymentMethodModel->findAll(),
        ];
        return view('admin/payment_methods/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Metode Pembayaran'];
        return view('admin/payment_methods/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_method' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->paymentMethodModel->insert([
            'nama_method' => $this->request->getPost('nama_method'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/admin/payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $method = $this->paymentMethodModel->find($id);
        if (!$method) {
            return redirect()->to('/admin/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        $data = [
            'title'  => 'Edit Metode Pembayaran',
            'method' => $method,
        ];
        return view('admin/payment_methods/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_method' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->paymentMethodModel->update($id, [
            'nama_method' => $this->request->getPost('nama_method'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/admin/payment-methods')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->paymentMethodModel->delete($id);
        return redirect()->to('/admin/payment-methods')->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
