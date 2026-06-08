<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index($id_category = null)
    {
        // Fetch public data for homepage
        $productModel  = new \App\Models\ProductModel();
        $categoryModel = new \App\Models\CategoryModel();
        $sellerModel   = new \App\Models\SellerModel();

        // Siapkan filter jika ada kategori yang dipilih
        $filters = [];
        if ($id_category !== null) {
            $filters['category'] = $id_category;
        }

        // Get limited featured products (aktif & verified seller) sesuai kategori (jika ada)
        $products = $productModel->getProductsWithDetails($filters);
        $products = array_slice($products, 0, 10); // Limit to 10 for featured

        $data = [
            'title'             => 'Pasar Digital - Belanja Segar Langsung dari Pasar',
            'categories'        => $categoryModel->findAll(),
            'products'          => $products,
            'sellers'           => $sellerModel->getAllWithUser('terverifikasi'),
            'selected_category' => $id_category, // Menyimpan ID kategori aktif
        ];

        return view('home/index', $data);
    }
}
