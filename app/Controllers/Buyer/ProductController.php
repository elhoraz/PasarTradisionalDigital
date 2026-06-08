<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ReviewModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->reviewModel   = new ReviewModel();
    }

    public function index()
    {
        $filters = [
            'category' => $this->request->getGet('category'),
            'search'   => $this->request->getGet('search'),
            'seller'   => $this->request->getGet('seller'),
        ];

        $data = [
            'title'      => 'Belanja Produk',
            'products'   => $this->productModel->getProductsWithDetails($filters),
            'categories' => $this->categoryModel->findAll(),
            'filters'    => $filters,
        ];
        return view('buyer/products/index', $data);
    }

    public function detail($id)
    {
        $product = $this->productModel->getProductDetail($id);
        if (!$product) {
            return redirect()->to('/buyer/products')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'        => $product['nama_product'],
            'product'      => $product,
            'reviews'      => $this->reviewModel->getByProduct($id),
            'avgRating'    => $this->reviewModel->getAverageRating($id),
            'sellerRating' => $this->reviewModel->getSellerRating($product['id_seller'])
        ];
        return view('buyer/products/detail', $data);
    }
}
