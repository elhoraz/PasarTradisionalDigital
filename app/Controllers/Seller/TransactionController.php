<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use App\Models\ProductModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $detailModel;
    protected $productModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->detailModel      = new TransactionDetailModel();
        $this->productModel     = new ProductModel();
    }

    public function index()
    {
        $id_seller = session()->get('id_seller');
        $data = [
            'title'        => 'Pesanan Masuk',
            'transactions' => $this->transactionModel->getBySeller($id_seller),
        ];
        return view('seller/transactions/index', $data);
    }

    public function detail($id)
    {
        $transaction = $this->transactionModel->getTransactionDetail($id);
        if (!$transaction) {
            return redirect()->to('/seller/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        $id_seller = session()->get('id_seller');
        $data = [
            'title'       => 'Detail Pesanan #' . $id,
            'transaction' => $transaction,
            'details'     => $this->detailModel->getByTransactionAndSeller($id, $id_seller),
        ];
        return view('seller/transactions/detail', $data);
    }

    public function updateStatus($id)
    {
        $transaction = $this->transactionModel->find($id);
        if (!$transaction) {
            return redirect()->to('/seller/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        $newStatus = $this->request->getPost('status');

        // Sellers can only update: diproses → dikirim
        if ($transaction['status'] === 'diproses' && $newStatus === 'dikirim') {
            $this->transactionModel->update($id, ['status' => 'dikirim']);
            return redirect()->to('/seller/transactions/detail/' . $id)->with('success', 'Status pesanan berhasil diperbarui ke "Dikirim".');
        }

        return redirect()->to('/seller/transactions/detail/' . $id)->with('error', 'Perubahan status tidak diizinkan.');
    }
}
