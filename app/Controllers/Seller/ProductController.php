<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SellerModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $sellerModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->sellerModel   = new SellerModel();
    }

    private function checkVerified()
    {
        $seller = $this->sellerModel->find(session()->get('id_seller'));
        if (!$seller || ($seller['status_verifikasi'] ?? '') !== 'terverifikasi') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkVerified()) {
            return redirect()->to('/seller/dashboard')->with('error', 'Akun Anda belum diverifikasi.');
        }

        $id_seller = session()->get('id_seller');
        $data = [
            'title'    => 'Kelola Produk',
            'products' => $this->productModel->getBySeller($id_seller),
        ];
        return view('seller/products/index', $data);
    }

    public function create()
    {
        if (!$this->checkVerified()) {
            return redirect()->to('/seller/dashboard')->with('error', 'Akun Anda belum diverifikasi.');
        }

        $data = [
            'title'      => 'Tambah Produk',
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('seller/products/create', $data);
    }

    public function store()
    {
        if (!$this->checkVerified()) {
            return redirect()->to('/seller/dashboard');
        }

        $rules = [
            'nama_product' => 'required|max_length[150]',
            'id_category'  => 'required|integer',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer|greater_than_equal_to[0]',
            'satuan'       => 'required|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productData = [
            'id_seller'    => session()->get('id_seller'),
            'id_category'  => $this->request->getPost('id_category'),
            'nama_product' => $this->request->getPost('nama_product'),
            'harga'        => $this->request->getPost('harga'),
            'stok'         => $this->request->getPost('stok'),
            'satuan'       => $this->request->getPost('satuan'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => 'aktif',
        ];

        // Handle image upload
        $gambar = $this->request->getFile('gambar');
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $newName = $gambar->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/products';
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $gambar->move($uploadPath, $newName);
            $productData['gambar'] = $newName;
        }

        $this->productModel->skipValidation(true)->insert($productData);
        return redirect()->to('/seller/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!$this->checkVerified()) {
            return redirect()->to('/seller/dashboard');
        }

        $product = $this->productModel->find($id);
        if (!$product || $product['id_seller'] != session()->get('id_seller')) {
            return redirect()->to('/seller/products')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('seller/products/edit', $data);
    }

    public function update($id)
    {
        if (!$this->checkVerified()) {
            return redirect()->to('/seller/dashboard');
        }

        $product = $this->productModel->find($id);
        if (!$product || $product['id_seller'] != session()->get('id_seller')) {
            return redirect()->to('/seller/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'nama_product' => 'required|max_length[150]',
            'id_category'  => 'required|integer',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer|greater_than_equal_to[0]',
            'satuan'       => 'required|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productData = [
            'id_category'  => $this->request->getPost('id_category'),
            'nama_product' => $this->request->getPost('nama_product'),
            'harga'        => $this->request->getPost('harga'),
            'stok'         => $this->request->getPost('stok'),
            'satuan'       => $this->request->getPost('satuan'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => $this->request->getPost('status') ?? 'aktif',
        ];

        $gambar = $this->request->getFile('gambar');
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            // Delete old image
            $uploadPath = ROOTPATH . 'public/uploads/products';
            if ($product['gambar'] && file_exists($uploadPath . '/' . $product['gambar'])) {
                unlink($uploadPath . '/' . $product['gambar']);
            }
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $newName = $gambar->getRandomName();
            $gambar->move($uploadPath, $newName);
            $productData['gambar'] = $newName;
        }

        $this->productModel->skipValidation(true)->update($id, $productData);
        return redirect()->to('/seller/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (!$product || $product['id_seller'] != session()->get('id_seller')) {
            return redirect()->to('/seller/products')->with('error', 'Produk tidak ditemukan.');
        }

        $uploadPath = ROOTPATH . 'public/uploads/products';
        if ($product['gambar'] && file_exists($uploadPath . '/' . $product['gambar'])) {
            unlink($uploadPath . '/' . $product['gambar']);
        }

        $this->productModel->delete($id);
        return redirect()->to('/seller/products')->with('success', 'Produk berhasil dihapus.');
    }
}
