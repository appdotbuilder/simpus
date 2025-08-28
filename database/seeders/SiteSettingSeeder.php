<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'SMK Teknologi Indonesia',
                'type' => 'text',
                'description' => 'Nama sekolah yang akan ditampilkan di sistem'
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image',
                'description' => 'Logo sekolah untuk kartu anggota dan dokumen'
            ],
            [
                'key' => 'library_name',
                'value' => 'Perpustakaan SMK Teknologi Indonesia',
                'type' => 'text',
                'description' => 'Nama perpustakaan'
            ],
            [
                'key' => 'library_address',
                'value' => 'Jl. Teknologi No. 123, Jakarta Selatan',
                'type' => 'text',
                'description' => 'Alamat perpustakaan'
            ],
            [
                'key' => 'library_phone',
                'value' => '(021) 1234-5678',
                'type' => 'text',
                'description' => 'Nomor telepon perpustakaan'
            ],
            [
                'key' => 'max_borrow_books',
                'value' => '3',
                'type' => 'number',
                'description' => 'Maksimal buku yang bisa dipinjam per transaksi'
            ],
            [
                'key' => 'borrow_duration_days',
                'value' => '7',
                'type' => 'number',
                'description' => 'Durasi peminjaman dalam hari'
            ],
            [
                'key' => 'fine_per_day',
                'value' => '1000',
                'type' => 'number',
                'description' => 'Denda per hari keterlambatan dalam rupiah'
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }
    }
}