<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\SellerModel;
use App\Models\ProductModel;
use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $sellerModel      = new SellerModel();
        $productModel     = new ProductModel();
        $transactionModel = new TransactionModel();

        $id_seller = session()->get('id_seller');
        $seller    = $sellerModel->find($id_seller);

        // Check verification status
        if (!$seller || ($seller['status_verifikasi'] ?? '') !== 'terverifikasi') {
            $data = [
                'title'  => 'Dashboard Pedagang',
                'seller' => $seller,
                'verified' => false,
            ];
            return view('seller/dashboard', $data);
        }

        $reviewModel      = new \App\Models\ReviewModel();
        
        $sellerRating = $reviewModel->getSellerRating($id_seller);

        $data = [
            'title'            => 'Dashboard Pedagang',
            'seller'           => $seller,
            'verified'         => true,
            'total_products'   => $productModel->where('id_seller', $id_seller)->countAllResults(),
            'active_products'  => $productModel->where(['id_seller' => $id_seller, 'status' => 'aktif'])->countAllResults(),
            'transactions'     => $transactionModel->getBySeller($id_seller),
            'sellerRating'     => $sellerRating,
            'sales_data'       => json_encode($transactionModel->getMonthlySalesSeller($id_seller)),
        ];

        return view('seller/dashboard', $data);
    }

    public function exportExcel()
    {
        $id_seller = session()->get('id_seller');
        if (!$id_seller) {
            return redirect()->to('/auth/login');
        }

        $transactionModel = new TransactionModel();
        $transactions = $transactionModel->getBySeller($id_seller);

        $filename = 'laporan_transaksi_toko_' . date('Ymd_His') . '.xls';
        
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$filename");
        
        echo '<table border="1" style="font-family: Arial, sans-serif; border-collapse: collapse; width: 100%;">';
        echo '<thead>';
        echo '<tr style="background-color: #1B4332; color: white; text-align: center; height: 40px;">';
        echo '<th>ID Transaksi</th>';
        echo '<th>Tanggal</th>';
        echo '<th>Nama Pembeli</th>';
        echo '<th>Metode Pembayaran</th>';
        echo '<th>Total Harga</th>';
        echo '<th>Status</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        
        foreach ($transactions as $row){
            echo '<tr>';
            echo '<td style="text-align:center;">' . $row['id_transaction'] . '</td>';
            echo '<td>' . date('d M Y, H:i', strtotime($row['tanggal_transaction'])) . '</td>';
            echo '<td>' . $row['nama_pembeli'] . '</td>';
            echo '<td>' . $row['nama_method'] . '</td>';
            echo '<td style="text-align:right;">Rp ' . number_format($row['total_harga'], 0, ',', '.') . '</td>';
            echo '<td style="text-align:center;">' . strtoupper($row['status']) . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        exit;
    }
}
