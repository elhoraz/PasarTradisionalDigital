<?php

namespace App\Controllers\Buyer;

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
        $id_buyer = session()->get('id_buyer');
        $data = [
            'title'        => 'Riwayat Transaksi',
            'transactions' => $this->transactionModel->getByBuyer($id_buyer),
        ];
        return view('buyer/transactions/index', $data);
    }

    public function detail($id)
    {
        $id_buyer = session()->get('id_buyer');
        $transaction = $this->transactionModel->getTransactionDetail($id);

        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        // Generate Midtrans Snap Token if awaiting payment and no token exists
        $snapToken = $transaction['payment_token'] ?? null;
        if ($transaction['status'] === 'menunggu_pembayaran' && empty($snapToken)) {
            \Midtrans\Config::$serverKey = getenv('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = getenv('MIDTRANS_IS_PRODUCTION') === 'true';
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // Gunakan order_id yang tersimpan atau buat baru dengan timestamp
            $orderId = !empty($transaction['midtrans_order_id'])
                ? $transaction['midtrans_order_id']
                : 'PD-' . $id . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => (int) $transaction['total_harga'],
                ],
                'customer_details' => [
                    'first_name' => $transaction['nama_pembeli'] ?? session()->get('nama'),
                    'email'      => $transaction['email'] ?? '',
                    'phone'      => $transaction['no_hp'] ?? '',
                ],
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $this->transactionModel->update($id, [
                    'payment_token'     => $snapToken,
                    'midtrans_order_id' => $orderId,
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Midtrans Snap Token Error: ' . $e->getMessage());
                $snapToken = null;
            }
        }

        $data = [
            'title'       => 'Detail Transaksi #' . $id,
            'transaction' => $transaction,
            'details'     => $this->detailModel->getByTransaction($id),
            'snapToken'   => $snapToken,
        ];
        return view('buyer/transactions/detail', $data);
    }

    public function uploadBukti($id)
    {
        $id_buyer = session()->get('id_buyer');
        $transaction = $this->transactionModel->find($id);

        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaction['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/buyer/transactions/detail/' . $id)->with('error', 'Bukti pembayaran hanya bisa diupload saat menunggu pembayaran.');
        }

        $bukti = $this->request->getFile('bukti_pembayaran');
        if (!$bukti || !$bukti->isValid() || $bukti->hasMoved()) {
            return redirect()->back()->with('error', 'File bukti pembayaran tidak valid.');
        }

        $newName = $bukti->getRandomName();
        $bukti->move(WRITEPATH . 'uploads/bukti_pembayaran', $newName);

        // Update transaction: set bukti and change status to diproses
        $this->transactionModel->update($id, [
            'bukti_pembayaran' => $newName,
            'status'           => 'diproses',
        ]);

        // Decrement stock for all items in this transaction
        $details = $this->detailModel->where('id_transaction', $id)->findAll();
        foreach ($details as $detail) {
            $this->productModel->decrementStock($detail['id_product'], $detail['kuantitas']);
        }

        return redirect()->to('/buyer/transactions/detail/' . $id)->with('success', 'Bukti pembayaran berhasil diupload. Pesanan sedang diproses.');
    }

    public function simulatePayment($id)
    {
        $id_buyer = session()->get('id_buyer');
        $transaction = $this->transactionModel->find($id);

        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaction['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/buyer/transactions/detail/' . $id)->with('error', 'Transaksi sudah diproses atau selesai.');
        }

        // Update transaction: set status to diproses
        $this->transactionModel->update($id, [
            'status' => 'diproses',
        ]);

        // Decrement stock for all items in this transaction
        $details = $this->detailModel->where('id_transaction', $id)->findAll();
        foreach ($details as $detail) {
            $this->productModel->decrementStock($detail['id_product'], $detail['kuantitas']);
        }

        return redirect()->to('/buyer/transactions/detail/' . $id)->with('success', 'Simulasi pembayaran berhasil! Pembayaran terverifikasi secara otomatis.');
    }

    public function confirmReceived($id)
    {
        $id_buyer = session()->get('id_buyer');
        $transaction = $this->transactionModel->find($id);

        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaction['status'] !== 'dikirim') {
            return redirect()->to('/buyer/transactions/detail/' . $id)->with('error', 'Konfirmasi hanya bisa dilakukan saat status "Dikirim".');
        }

        $this->transactionModel->update($id, ['status' => 'selesai']);
        return redirect()->to('/buyer/transactions/detail/' . $id)->with('success', 'Pesanan dikonfirmasi selesai. Anda dapat memberikan ulasan.');
    }

    public function cancel($id)
    {
        $id_buyer = session()->get('id_buyer');
        $transaction = $this->transactionModel->find($id);

        if (!$transaction || $transaction['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaction['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/buyer/transactions/detail/' . $id)->with('error', 'Pesanan hanya dapat dibatalkan jika belum dibayar.');
        }

        $alasan = $this->request->getPost('alasan_batal');
        if (empty(trim($alasan))) {
            return redirect()->back()->with('error', 'Alasan pembatalan wajib diisi.');
        }

        // Cancel the transaction
        $this->transactionModel->update($id, [
            'status' => 'dibatalkan',
            'alasan_batal' => strip_tags($alasan)
        ]);
        
        return redirect()->to('/buyer/transactions/detail/' . $id)->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
