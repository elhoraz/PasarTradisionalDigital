<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'reviews';
    protected $primaryKey       = 'id_review';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_transaction', 'id_buyer', 'id_product', 'rating', 'komentar', 'tanggal_ulasan'
    ];

    protected $validationRules = [
        'rating'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
    ];

    protected $validationMessages = [
        'rating' => [
            'required'              => 'Rating wajib diisi.',
            'greater_than_equal_to' => 'Rating minimal 1.',
            'less_than_equal_to'    => 'Rating maksimal 5.',
        ],
    ];

    /**
     * Get reviews for a product
     */
    public function getByProduct(int $id_product)
    {
        return $this->select('reviews.*, users.nama as nama_pembeli')
                    ->join('buyers', 'buyers.id_buyer = reviews.id_buyer')
                    ->join('users', 'users.id_user = buyers.id_user')
                    ->where('reviews.id_product', $id_product)
                    ->orderBy('reviews.tanggal_ulasan', 'DESC')
                    ->findAll();
    }

    /**
     * Get average rating for a product
     */
    public function getAverageRating(int $id_product)
    {
        $result = $this->selectAvg('rating', 'avg_rating')
                       ->selectCount('id_review', 'total_review')
                       ->where('id_product', $id_product)
                       ->first();
        return $result;
    }

    /**
     * Get average rating for a seller (all products)
     */
    public function getSellerRating(int $id_seller)
    {
        $result = $this->selectAvg('reviews.rating', 'avg_rating')
                       ->selectCount('reviews.id_review', 'total_review')
                       ->join('products', 'products.id_product = reviews.id_product')
                       ->where('products.id_seller', $id_seller)
                       ->first();
        return $result;
    }

    /**
     * Check if review already exists for a product in a transaction
     */
    public function hasReviewed(int $id_transaction, int $id_buyer, int $id_product): bool
    {
        return $this->where([
            'id_transaction' => $id_transaction,
            'id_buyer'       => $id_buyer,
            'id_product'     => $id_product,
        ])->countAllResults() > 0;
    }
}
