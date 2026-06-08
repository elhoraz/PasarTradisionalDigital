<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id_category';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_category', 'deskripsi', 'gambar_ikon'
    ];

    protected $validationRules = [
        'nama_category' => 'required|max_length[100]',
    ];

    protected $validationMessages = [
        'nama_category' => [
            'required' => 'Nama kategori wajib diisi.',
        ],
    ];

    /**
     * Get category with product count
     */
    public function getCategoriesWithProductCount()
    {
        return $this->select('categories.*, COUNT(products.id_product) as jumlah_produk')
                    ->join('products', 'products.id_category = categories.id_category', 'left')
                    ->groupBy('categories.id_category')
                    ->findAll();
    }
}
