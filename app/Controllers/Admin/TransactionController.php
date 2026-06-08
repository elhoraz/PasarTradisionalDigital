<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $detailModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->detailModel      = new TransactionDetailModel();
    }

    public function index()
    {
        $data = [
            'title'        => 'Monitor Transaksi',
            'transactions' => $this->transactionModel->getAllWithDetails(),
        ];
        return view('admin/transactions/index', $data);
    }

    public function detail($id)
    {
        $transaction = $this->transactionModel->getTransactionDetail($id);
        if (!$transaction) {
            return redirect()->to('/admin/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        $data = [
            'title'       => 'Detail Transaksi #' . $id,
            'transaction' => $transaction,
            'details'     => $this->detailModel->getByTransaction($id),
        ];
        return view('admin/transactions/detail', $data);
    }
}
