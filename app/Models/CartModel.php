<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id_cart';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_buyer', 'id_product', 'kuantitas', 'tanggal_ditambahkan'
    ];

    /**
     * Get cart items for a buyer with product details
     */
    public function getCartWithProducts(int $id_buyer)
    {
        return $this->select('carts.*, products.nama_product, products.harga, products.stok, products.gambar, products.satuan, sellers.nama_toko')
                    ->join('products', 'products.id_product = carts.id_product')
                    ->join('sellers', 'sellers.id_seller = products.id_seller')
                    ->where('carts.id_buyer', $id_buyer)
                    ->findAll();
    }

    /**
     * Get cart total for a buyer
     */
    public function getCartTotal(int $id_buyer)
    {
        $items = $this->getCartWithProducts($id_buyer);
        $total = 0;
        foreach ($items as $item) {
            $total += $item['harga'] * $item['kuantitas'];
        }
        return $total;
    }

    /**
     * Check if product already in cart
     */
    public function getExistingCartItem(int $id_buyer, int $id_product)
    {
        return $this->where([
            'id_buyer'   => $id_buyer,
            'id_product' => $id_product,
        ])->first();
    }

    /**
     * Clear cart for buyer
     */
    public function clearCart(int $id_buyer)
    {
        return $this->where('id_buyer', $id_buyer)->delete();
    }
}
