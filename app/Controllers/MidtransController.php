<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use App\Models\ProductModel;

class MidtransController extends BaseController
{
    public function notification()
    {
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = getenv('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = getenv('MIDTRANS_IS_PRODUCTION') === 'true';

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()])->setStatusCode(500);
        }

        $transactionStatus = $notif->transaction_status;
        $orderId = $notif->order_id; // e.g. PASARDIGITAL-123
        $fraudStatus = $notif->fraud_status;

        $transactionModel = new TransactionModel();
        $detailModel = new TransactionDetailModel();
        $productModel = new ProductModel();

        // Find transaction by midtrans_order_id
        $transaction = $transactionModel->where('midtrans_order_id', $orderId)->first();
        
        if (!$transaction) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Transaction not found for order_id: ' . $orderId])->setStatusCode(404);
        }

        $id_transaction = $transaction['id_transaction'];

        // Only process if status is still waiting for payment
        if ($transaction['status'] !== 'menunggu_pembayaran') {
            return $this->response->setJSON(['status' => 'ignored', 'message' => 'Transaction already processed']);
        }

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                // Ignore challenge
            } else if ($fraudStatus == 'accept') {
                // Success
                $this->processSuccessPayment($id_transaction, $transactionModel, $detailModel, $productModel);
            }
        } else if ($transactionStatus == 'settlement') {
            // Success
            $this->processSuccessPayment($id_transaction, $transactionModel, $detailModel, $productModel);
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            // Failed
            $transactionModel->update($id_transaction, ['status' => 'dibatalkan']);
        }

        return $this->response->setJSON(['status' => 'ok']);
    }

    private function processSuccessPayment($id_transaction, $transactionModel, $detailModel, $productModel)
    {
        $transactionModel->update($id_transaction, [
            'status' => 'diproses',
        ]);

        // Decrement stock
        $details = $detailModel->where('id_transaction', $id_transaction)->findAll();
        foreach ($details as $detail) {
            $productModel->decrementStock($detail['id_product'], $detail['kuantitas']);
        }
    }
}
