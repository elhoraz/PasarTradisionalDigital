<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $this->db->table('users')->insert([
            'nama'          => 'Administrator',
            'email'         => 'admin@pasardigital.com',
            'password'      => password_hash('admin123', PASSWORD_DEFAULT),
            'no_hp'         => '081234567890',
            'alamat'        => 'Kantor Pusat Pasar Digital',
            'role'          => 'admin',
            'tanggal_daftar' => date('Y-m-d H:i:s'),
        ]);

        // Create default payment methods
        $this->db->table('payment_methods')->insertBatch([
            [
                'nama_method' => 'QRIS',
                'keterangan'  => 'Pembayaran melalui scan QRIS',
            ],
            [
                'nama_method' => 'Transfer Bank',
                'keterangan'  => 'Pembayaran melalui transfer bank',
            ],
            [
                'nama_method' => 'Tunai di Tempat',
                'keterangan'  => 'Bayar langsung saat barang diterima (COD)',
            ],
        ]);

        // Create default categories
        $this->db->table('categories')->insertBatch([
            ['nama_category' => 'Sayuran', 'deskripsi' => 'Aneka sayuran segar dari petani lokal'],
            ['nama_category' => 'Buah-buahan', 'deskripsi' => 'Buah-buahan segar pilihan'],
            ['nama_category' => 'Daging & Ikan', 'deskripsi' => 'Daging dan ikan segar'],
            ['nama_category' => 'Bumbu Dapur', 'deskripsi' => 'Rempah-rempah dan bumbu masakan'],
            ['nama_category' => 'Sembako', 'deskripsi' => 'Beras, gula, minyak, dan kebutuhan pokok'],
            ['nama_category' => 'Jajanan Pasar', 'deskripsi' => 'Kue tradisional dan jajanan pasar'],
        ]);
    }
}
