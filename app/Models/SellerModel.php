<?php

namespace App\Models;

use CodeIgniter\Model;

class SellerModel extends Model
{
    protected $table            = 'sellers';
    protected $primaryKey       = 'id_seller';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_user', 'nama_toko', 'alamat_toko', 'nama_bank', 'nomor_rekening', 'qris_image', 'status_verifikasi', 'foto_toko'
    ];

    protected $validationRules = [
        'id_user'   => 'required|integer',
        'nama_toko' => 'required|max_length[100]',
    ];

    protected $validationMessages = [
        'nama_toko' => [
            'required' => 'Nama toko wajib diisi.',
        ],
    ];

    /**
     * Get seller with user info
     */
    public function getSellerWithUser(int $id_seller)
    {
        return $this->select('sellers.*, users.nama, users.email, users.no_hp')
                    ->join('users', 'users.id_user = sellers.id_user', 'left')
                    ->where('sellers.id_seller', $id_seller)
                    ->first();
    }

    /**
     * Get seller by user ID
     */
    public function getByUserId(int $id_user)
    {
        return $this->where('id_user', $id_user)->first();
    }

    /**
     * Get all sellers with user info (for admin verification)
     */
    public function getAllWithUser(string $status = null)
    {
        $builder = $this->select('sellers.*, users.nama, users.email, users.no_hp')
                        ->join('users', 'users.id_user = sellers.id_user', 'left');

        if ($status) {
            $builder->where('sellers.status_verifikasi', $status);
        }

        return $builder->findAll();
    }
}
