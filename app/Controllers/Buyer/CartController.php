<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel    = new CartModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $id_buyer = session()->get('id_buyer');
        $cartItems = $this->cartModel->getCartWithProducts($id_buyer);
        $total = $this->cartModel->getCartTotal($id_buyer);

        $data = [
            'title'     => 'Keranjang Belanja',
            'cartItems' => $cartItems,
            'total'     => $total,
        ];
        return view('buyer/cart/index', $data);
    }

    public function add()
    {
        $id_buyer  = session()->get('id_buyer');
        $id_product = $this->request->getPost('id_product');
        $kuantitas  = (int) $this->request->getPost('kuantitas') ?: 1;

        // Check if product exists and has stock
        $product = $this->productModel->find($id_product);
        if (!$product || $product['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        if ($kuantitas > $product['stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        // Check if already in cart
        $existing = $this->cartModel->getExistingCartItem($id_buyer, $id_product);
        if ($existing) {
            $newQty = $existing['kuantitas'] + $kuantitas;
            if ($newQty > $product['stok']) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi.');
            }
            $this->cartModel->update($existing['id_cart'], ['kuantitas' => $newQty]);
        } else {
            $this->cartModel->insert([
                'id_buyer'            => $id_buyer,
                'id_product'          => $id_product,
                'kuantitas'           => $kuantitas,
                'tanggal_ditambahkan' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/buyer/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function addAndCheckout()
    {
        $id_buyer  = session()->get('id_buyer');
        $id_product = $this->request->getPost('id_product');
        $kuantitas  = (int) $this->request->getPost('kuantitas') ?: 1;

        // Check if product exists and has stock
        $product = $this->productModel->find($id_product);
        if (!$product || $product['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        if ($kuantitas > $product['stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        // Check if already in cart
        $existing = $this->cartModel->getExistingCartItem($id_buyer, $id_product);
        if ($existing) {
            $newQty = $existing['kuantitas'] + $kuantitas;
            if ($newQty > $product['stok']) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi.');
            }
            $this->cartModel->update($existing['id_cart'], ['kuantitas' => $newQty]);
        } else {
            $this->cartModel->insert([
                'id_buyer'            => $id_buyer,
                'id_product'          => $id_product,
                'kuantitas'           => $kuantitas,
                'tanggal_ditambahkan' => date('Y-m-d H:i:s'),
            ]);
        }

        // Redirect directly to checkout
        return redirect()->to('/buyer/checkout');
    }

    public function update($id_cart)
    {
        $id_buyer = session()->get('id_buyer');
        $cart = $this->cartModel->find($id_cart);

        if (!$cart || $cart['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $kuantitas = (int) $this->request->getPost('kuantitas');

        if ($kuantitas <= 0) {
            $this->cartModel->delete($id_cart);
            return redirect()->to('/buyer/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        // Check stock
        $product = $this->productModel->find($cart['id_product']);
        if ($kuantitas > $product['stok']) {
            return redirect()->to('/buyer/cart')->with('error', 'Stok tidak mencukupi.');
        }

        $this->cartModel->update($id_cart, ['kuantitas' => $kuantitas]);
        return redirect()->to('/buyer/cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function delete($id_cart)
    {
        $id_buyer = session()->get('id_buyer');
        $cart = $this->cartModel->find($id_cart);

        if (!$cart || $cart['id_buyer'] != $id_buyer) {
            return redirect()->to('/buyer/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $this->cartModel->delete($id_cart);
        return redirect()->to('/buyer/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
