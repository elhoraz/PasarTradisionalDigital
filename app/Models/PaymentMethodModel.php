<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentMethodModel extends Model
{
    protected $table            = 'payment_methods';
    protected $primaryKey       = 'id_method';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_method', 'keterangan'
    ];

    protected $validationRules = [
        'nama_method' => 'required|max_length[100]',
    ];

    protected $validationMessages = [
        'nama_method' => [
            'required' => 'Nama metode pembayaran wajib diisi.',
        ],
    ];
}
