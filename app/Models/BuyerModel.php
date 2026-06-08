<?php

namespace App\Models;

use CodeIgniter\Model;

class BuyerModel extends Model
{
    protected $table            = 'buyers';
    protected $primaryKey       = 'id_buyer';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_user', 'poin_loyalty', 'tanggal_bergabung'
    ];

    /**
     * Get buyer by user ID
     */
    public function getByUserId(int $id_user)
    {
        return $this->where('id_user', $id_user)->first();
    }

    /**
     * Get buyer with user info
     */
    public function getBuyerWithUser(int $id_buyer)
    {
        return $this->select('buyers.*, users.nama, users.email, users.no_hp, users.alamat')
                    ->join('users', 'users.id_user = buyers.id_user')
                    ->where('buyers.id_buyer', $id_buyer)
                    ->first();
    }
}
