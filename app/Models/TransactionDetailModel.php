<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table            = 'transaction_details';
    protected $primaryKey       = 'id_detail';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_transaction', 'id_product', 'kuantitas', 'harga_satuan', 'subtotal'
    ];

    /**
     * Get details for a transaction
     */
    public function getByTransaction(int $id_transaction)
    {
        return $this->select('transaction_details.*, products.nama_product, products.gambar, products.satuan, sellers.nama_toko, sellers.nama_bank, sellers.nomor_rekening, sellers.qris_image')
                    ->join('products', 'products.id_product = transaction_details.id_product')
                    ->join('sellers', 'sellers.id_seller = products.id_seller')
                    ->where('transaction_details.id_transaction', $id_transaction)
                    ->findAll();
    }

    /**
     * Get details for a transaction filtered by seller
     */
    public function getByTransactionAndSeller(int $id_transaction, int $id_seller)
    {
        return $this->select('transaction_details.*, products.nama_product, products.gambar, products.satuan')
                    ->join('products', 'products.id_product = transaction_details.id_product')
                    ->where('transaction_details.id_transaction', $id_transaction)
                    ->where('products.id_seller', $id_seller)
                    ->findAll();
    }
}
