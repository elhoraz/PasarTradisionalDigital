<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use App\Models\PaymentMethodModel;
use App\Models\ProductModel;

class CheckoutController extends BaseController
{
    protected $cartModel;
    protected $transactionModel;
    protected $detailModel;
    protected $paymentMethodModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel          = new CartModel();
        $this->transactionModel   = new TransactionModel();
        $this->detailModel        = new TransactionDetailModel();
        $this->paymentMethodModel = new PaymentMethodModel();
        $this->productModel       = new ProductModel();
    }

    public function index()
    {
        $id_buyer  = session()->get('id_buyer');
        $cartItems = $this->cartModel->getCartWithProducts($id_buyer);

        if (empty($cartItems)) {
            return redirect()->to('/buyer/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $total = $this->cartModel->getCartTotal($id_buyer);

        $data = [
            'title'          => 'Checkout',
            'cartItems'      => $cartItems,
            'total'          => $total,
            'paymentMethods' => $this->paymentMethodModel->findAll(),
        ];
        return view('buyer/checkout/index', $data);
    }

    public function process()
    {
        $id_buyer = session()->get('id_buyer');
        $cartItems = $this->cartModel->getCartWithProducts($id_buyer);

        if (empty($cartItems)) {
            return redirect()->to('/buyer/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $rules = [
            'id_method'         => 'required|integer',
            'alamat_pengiriman' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_method = $this->request->getPost('id_method');
        $paymentMethod = $this->paymentMethodModel->find($id_method);

        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['harga'] * $item['kuantitas'];
        }

        // Determine initial status
        $isCOD = ($paymentMethod && stripos($paymentMethod['nama_method'], 'Tunai') !== false);
        $status = $isCOD ? 'diproses' : 'menunggu_pembayaran';

        // Create transaction
        $transactionData = [
            'id_buyer'             => $id_buyer,
            'id_method'            => $id_method,
            'total_harga'          => $total,
            'status'               => $status,
            'tanggal_transaction'  => date('Y-m-d H:i:s'),
            'alamat_pengiriman'    => $this->request->getPost('alamat_pengiriman'),
        ];

        $id_transaction = $this->transactionModel->insert($transactionData);

        // Create transaction details
        foreach ($cartItems as $item) {
            $subtotal = $item['harga'] * $item['kuantitas'];
            $this->detailModel->insert([
                'id_transaction' => $id_transaction,
                'id_product'     => $item['id_product'],
                'kuantitas'      => $item['kuantitas'],
                'harga_satuan'   => $item['harga'],
                'subtotal'       => $subtotal,
            ]);

            // If COD, decrement stock immediately
            if ($isCOD) {
                $this->productModel->decrementStock($item['id_product'], $item['kuantitas']);
            }
        }

        // Clear cart
        $this->cartModel->clearCart($id_buyer);

        if (!$isCOD) {
            // Setup Midtrans
            \Midtrans\Config::$serverKey = getenv('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = getenv('MIDTRANS_IS_PRODUCTION') === 'true';
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // Order ID harus unik di Midtrans — tambahkan timestamp agar tidak konflik
            $orderId = 'PD-' . $id_transaction . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => session()->get('nama'),
                    'email'      => session()->get('email') ?? '',
                    'phone'      => session()->get('no_hp') ?? '',
                ]
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $this->transactionModel->update($id_transaction, [
                    'payment_token' => $snapToken,
                    'midtrans_order_id' => $orderId,
                ]);
            } catch (\Exception $e) {
                // Rollback: hapus transaksi yang sudah dibuat jika Midtrans gagal
                $this->detailModel->where('id_transaction', $id_transaction)->delete();
                $this->transactionModel->delete($id_transaction);
                return redirect()->to('/buyer/checkout')->with('error', 'Gagal memproses pembayaran Midtrans: ' . $e->getMessage());
            }
        }

        return redirect()->to('/buyer/transactions/detail/' . $id_transaction)
                         ->with('success', 'Pesanan berhasil dibuat! ' . ($isCOD ? '' : 'Silakan selesaikan pembayaran.'));
    }
}
