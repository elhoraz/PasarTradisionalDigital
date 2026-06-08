<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\ReviewModel;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use App\Models\ProductModel;

class ReviewController extends BaseController
{
    protected $reviewModel;
    protected $transactionModel;
    protected $detailModel;
    protected $productModel;

    public function __construct()
    {
        $this->reviewModel      = new ReviewModel();
        $this->transactionModel = new TransactionModel();
        $this->detailModel      = new TransactionDetailModel();
        $this->productModel     = new ProductModel();
    }

    public function create($id_transaction, $id_product)
    {
        $id_buyer = session()->get('id_buyer');

        // Check transaction exists and belongs to buyer
        $transaction = $this->transactionModel->find($id_transaction);
        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        // Check transaction is completed
        if ($transaction['status'] !== 'selesai') {
            return redirect()->to('/buyer/transactions/detail/' . $id_transaction)->with('error', 'Ulasan hanya bisa diberikan setelah pesanan selesai.');
        }

        // Check if already reviewed
        if ($this->reviewModel->hasReviewed($id_transaction, $id_buyer, $id_product)) {
            return redirect()->to('/buyer/transactions/detail/' . $id_transaction)->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        $product = $this->productModel->find($id_product);

        $data = [
            'title'          => 'Beri Ulasan',
            'transaction'    => $transaction,
            'product'        => $product,
            'id_transaction' => $id_transaction,
            'id_product'     => $id_product,
        ];
        return view('buyer/reviews/create', $data);
    }

    public function store()
    {
        $id_buyer       = session()->get('id_buyer');
        $id_transaction = $this->request->getPost('id_transaction');
        $id_product     = $this->request->getPost('id_product');

        // Validate
        $rules = [
            'rating'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'komentar' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check transaction
        $transaction = $this->transactionModel->find($id_transaction);
        if (!$transaction || $transaction['id_buyer'] != $id_buyer || $transaction['status'] !== 'selesai') {
            return redirect()->to('/buyer/transactions')->with('error', 'Tidak dapat memberikan ulasan.');
        }

        // Check duplicate
        if ($this->reviewModel->hasReviewed($id_transaction, $id_buyer, $id_product)) {
            return redirect()->to('/buyer/transactions/detail/' . $id_transaction)->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        $this->reviewModel->insert([
            'id_transaction' => $id_transaction,
            'id_buyer'       => $id_buyer,
            'id_product'     => $id_product,
            'rating'         => $this->request->getPost('rating'),
            'komentar'       => $this->request->getPost('komentar'),
            'tanggal_ulasan' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/buyer/transactions/detail/' . $id_transaction)->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }
}
