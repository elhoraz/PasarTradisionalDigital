<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\ReviewModel;
use App\Models\ProductModel;

class ReviewController extends BaseController
{
    public function index()
    {
        $reviewModel  = new ReviewModel();
        $productModel = new ProductModel();

        $id_seller = session()->get('id_seller');
        $products  = $productModel->where('id_seller', $id_seller)->findAll();

        $reviews = [];
        foreach ($products as $product) {
            $productReviews = $reviewModel->getByProduct($product['id_product']);
            if (!empty($productReviews)) {
                $reviews[$product['nama_product']] = $productReviews;
            }
        }

        $data = [
            'title'   => 'Ulasan Produk',
            'reviews' => $reviews,
        ];
        return view('seller/reviews/index', $data);
    }
}
