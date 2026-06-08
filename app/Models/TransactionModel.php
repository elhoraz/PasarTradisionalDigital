<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id_transaction';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_buyer', 'id_method', 'total_harga', 'status',
        'tanggal_transaction', 'alamat_pengiriman', 'bukti_pembayaran',
        'payment_token', 'midtrans_order_id', 'alasan_batal'
    ];

    /**
     * Get transactions for buyer with payment method info
     */
    public function getByBuyer(int $id_buyer)
    {
        return $this->select('transactions.*, payment_methods.nama_method')
                    ->join('payment_methods', 'payment_methods.id_method = transactions.id_method')
                    ->where('transactions.id_buyer', $id_buyer)
                    ->orderBy('transactions.tanggal_transaction', 'DESC')
                    ->findAll();
    }

    /**
     * Get transactions for seller (from their products)
     */
    public function getBySeller(int $id_seller)
    {
        return $this->select('transactions.*, payment_methods.nama_method, users.nama as nama_pembeli, buyers.id_buyer')
                    ->join('payment_methods', 'payment_methods.id_method = transactions.id_method')
                    ->join('buyers', 'buyers.id_buyer = transactions.id_buyer')
                    ->join('users', 'users.id_user = buyers.id_user')
                    ->join('transaction_details', 'transaction_details.id_transaction = transactions.id_transaction')
                    ->join('products', 'products.id_product = transaction_details.id_product')
                    ->where('products.id_seller', $id_seller)
                    ->groupBy('transactions.id_transaction')
                    ->orderBy('transactions.tanggal_transaction', 'DESC')
                    ->findAll();
    }

    /**
     * Get all transactions (for admin)
     */
    public function getAllWithDetails()
    {
        return $this->select('transactions.*, payment_methods.nama_method, users.nama as nama_pembeli')
                    ->join('payment_methods', 'payment_methods.id_method = transactions.id_method')
                    ->join('buyers', 'buyers.id_buyer = transactions.id_buyer')
                    ->join('users', 'users.id_user = buyers.id_user')
                    ->orderBy('transactions.tanggal_transaction', 'DESC')
                    ->findAll();
    }

    /**
     * Get single transaction detail
     */
    public function getTransactionDetail(int $id_transaction)
    {
        return $this->select('transactions.*, payment_methods.nama_method, users.nama as nama_pembeli, users.no_hp, users.email')
                    ->join('payment_methods', 'payment_methods.id_method = transactions.id_method')
                    ->join('buyers', 'buyers.id_buyer = transactions.id_buyer')
                    ->join('users', 'users.id_user = buyers.id_user')
                    ->where('transactions.id_transaction', $id_transaction)
                    ->first();
    }

    /**
     * Get monthly sales and transaction counts for Admin (Platform)
     * Groups by YYYY-MM
     */
    public function getMonthlySalesAdmin(int $months = 6)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        $builder->select("DATE_FORMAT(tanggal_transaction, '%Y-%m') as month, COUNT(id_transaction) as total_transactions, SUM(total_harga) as total_revenue");
        $builder->where('status !=', 'dibatalkan');
        $builder->groupBy("month");
        $builder->orderBy("month", "DESC");
        $builder->limit($months);
        
        $query = $builder->get();
        // Return in ascending order (oldest first for chart)
        return array_reverse($query->getResultArray());
    }

    /**
     * Get monthly sales and transaction counts for Seller
     */
    public function getMonthlySalesSeller(int $id_seller, int $months = 6)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        $builder->select("DATE_FORMAT(transactions.tanggal_transaction, '%Y-%m') as month, COUNT(DISTINCT transactions.id_transaction) as total_transactions, SUM(transaction_details.harga_satuan * transaction_details.kuantitas) as total_revenue");
        $builder->join('transaction_details', 'transaction_details.id_transaction = transactions.id_transaction');
        $builder->join('products', 'products.id_product = transaction_details.id_product');
        $builder->where('products.id_seller', $id_seller);
        $builder->where('transactions.status !=', 'dibatalkan');
        $builder->groupBy("month");
        $builder->orderBy("month", "DESC");
        $builder->limit($months);
        
        $query = $builder->get();
        // Return in ascending order (oldest first for chart)
        return array_reverse($query->getResultArray());
    }
}
