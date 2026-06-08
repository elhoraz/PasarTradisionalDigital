<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\BuyerModel;
use App\Models\TransactionModel;
use App\Models\CartModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $buyerModel       = new BuyerModel();
        $transactionModel = new TransactionModel();
        $cartModel        = new CartModel();

        $id_buyer = session()->get('id_buyer');

        $data = [
            'title'        => 'Dashboard Pembeli',
            'buyer'        => $buyerModel->find($id_buyer),
            'transactions' => $transactionModel->getByBuyer($id_buyer),
            'cart_count'   => $cartModel->where('id_buyer', $id_buyer)->countAllResults(),
        ];

        return view('buyer/dashboard', $data);
    }
}
