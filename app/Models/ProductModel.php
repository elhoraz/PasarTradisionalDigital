<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id_product';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_seller', 'id_category', 'nama_product', 'harga', 'stok',
        'satuan', 'deskripsi', 'gambar', 'status'
    ];

    protected $validationRules = [
        'id_seller'    => 'required|integer',
        'id_category'  => 'required|integer',
        'nama_product' => 'required|max_length[150]',
        'harga'        => 'required|decimal',
        'stok'         => 'required|integer|greater_than_equal_to[0]',
        'satuan'       => 'required|max_length[20]',
    ];

    protected $validationMessages = [
        'nama_product' => [
            'required' => 'Nama produk wajib diisi.',
        ],
        'harga' => [
            'required' => 'Harga wajib diisi.',
            'decimal'  => 'Harga harus berupa angka.',
        ],
        'stok' => [
            'required'               => 'Stok wajib diisi.',
            'greater_than_equal_to'  => 'Stok tidak boleh negatif.',
        ],
    ];

    /**
     * Get products with seller and category info
     */
    public function getProductsWithDetails($filters = [])
    {
        $builder = $this->select('products.*, categories.nama_category, sellers.nama_toko, users.nama as nama_penjual')
                        ->join('categories', 'categories.id_category = products.id_category')
                        ->join('sellers', 'sellers.id_seller = products.id_seller')
                        ->join('users', 'users.id_user = sellers.id_user', 'left')
                        ->where('products.status', 'aktif')
                        ->where('sellers.status_verifikasi', 'terverifikasi');

        if (!empty($filters['category'])) {
            $builder->where('products.id_category', $filters['category']);
        }

        if (!empty($filters['search'])) {
            $builder->groupStart()
                    ->like('products.nama_product', $filters['search'])
                    ->orLike('products.deskripsi', $filters['search'])
                    ->orLike('sellers.nama_toko', $filters['search'])
                    ->groupEnd();
        }

        if (!empty($filters['seller'])) {
            $builder->where('products.id_seller', $filters['seller']);
        }

        return $builder->findAll();
    }

    /**
     * Get single product with full details
     */
    public function getProductDetail(int $id_product)
    {
        return $this->select('products.*, categories.nama_category, sellers.nama_toko, sellers.id_seller, users.nama as nama_penjual')
                    ->join('categories', 'categories.id_category = products.id_category')
                    ->join('sellers', 'sellers.id_seller = products.id_seller')
                    ->join('users', 'users.id_user = sellers.id_user', 'left')
                    ->where('products.id_product', $id_product)
                    ->first();
    }

    /**
     * Get products by seller
     */
    public function getBySeller(int $id_seller)
    {
        return $this->select('products.*, categories.nama_category')
                    ->join('categories', 'categories.id_category = products.id_category')
                    ->where('products.id_seller', $id_seller)
                    ->findAll();
    }

    /**
     * Decrement stock
     */
    public function decrementStock(int $id_product, int $qty)
    {
        return $this->set('stok', 'stok - ' . (int)$qty, false)
                    ->where('id_product', $id_product)
                    ->update();
    }
}
