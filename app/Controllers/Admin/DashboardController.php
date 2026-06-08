<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SellerModel;
use App\Models\TransactionModel;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userModel        = new UserModel();
        $sellerModel      = new SellerModel();
        $transactionModel = new TransactionModel();
        $productModel     = new ProductModel();
        $categoryModel    = new CategoryModel();

        $data = [
            'title'              => 'Dashboard Admin',
            'total_users'        => $userModel->countAllResults(),
            'total_sellers'      => $sellerModel->countAllResults(),
            'pending_sellers'    => $sellerModel->where('status_verifikasi', 'pending')->countAllResults(),
            'total_transactions' => $transactionModel->countAllResults(),
            'total_products'     => $productModel->countAllResults(),
            'total_categories'   => $categoryModel->countAllResults(),
            'recent_transactions'=> $transactionModel->getAllWithDetails(),
            'sales_data'         => json_encode($transactionModel->getMonthlySalesAdmin()),
        ];

        return view('admin/dashboard', $data);
    }

    public function exportExcel()
    {
        $transactionModel = new TransactionModel();
        $transactions = $transactionModel->getAllWithDetails();

        $filename = 'laporan_transaksi_platform_' . date('Ymd_His') . '.xls';
        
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
