<?php

namespace Database\Seeders;

use App\Models\BookCategory;
use App\Models\BookSource;
use App\Models\BookType;
use App\Models\LibraryClass;
use App\Models\Major;
use Illuminate\Database\Seeder;

class LibraryMasterDataSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Classes
        $classes = [
            ['name' => 'X', 'description' => 'Kelas 10'],
            ['name' => 'XI', 'description' => 'Kelas 11'],
            ['name' => 'XII', 'description' => 'Kelas 12'],
        ];

        foreach ($classes as $class) {
            LibraryClass::create($class);
        }

        // Majors
        $majors = [
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ', 'description' => 'Jurusan TKJ'],
            ['name' => 'Multimedia', 'code' => 'MM', 'description' => 'Jurusan Multimedia'],
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL', 'description' => 'Jurusan RPL'],
            ['name' => 'Akuntansi', 'code' => 'AK', 'description' => 'Jurusan Akuntansi'],
            ['name' => 'Administrasi Perkantoran', 'code' => 'AP', 'description' => 'Jurusan AP'],
        ];

        foreach ($majors as $major) {
            Major::create($major);
        }

        // Book Categories
        $categories = [
            ['name' => 'Fiksi', 'code' => 'FIC', 'description' => 'Buku-buku fiksi dan novel'],
            ['name' => 'Non-Fiksi', 'code' => 'NF', 'description' => 'Buku-buku non-fiksi'],
            ['name' => 'Referensi', 'code' => 'REF', 'description' => 'Buku referensi dan ensiklopedia'],
            ['name' => 'Pelajaran', 'code' => 'EDU', 'description' => 'Buku pelajaran sekolah'],
            ['name' => 'Teknologi', 'code' => 'TECH', 'description' => 'Buku-buku teknologi dan komputer'],
            ['name' => 'Sejarah', 'code' => 'HIST', 'description' => 'Buku-buku sejarah'],
            ['name' => 'Biografi', 'code' => 'BIO', 'description' => 'Buku biografi tokoh'],
        ];

        foreach ($categories as $category) {
            BookCategory::create($category);
        }

        // Book Types
        $types = [
            ['name' => 'Buku Teks', 'description' => 'Buku teks pelajaran'],
            ['name' => 'Novel', 'description' => 'Novel dan cerita'],
            ['name' => 'Ensiklopedia', 'description' => 'Buku ensiklopedia'],
            ['name' => 'Kamus', 'description' => 'Kamus bahasa'],
            ['name' => 'Majalah', 'description' => 'Majalah dan jurnal'],
            ['name' => 'Komik', 'description' => 'Buku komik'],
        ];

        foreach ($types as $type) {
            BookType::create($type);
        }

        // Book Sources
        $sources = [
            ['name' => 'Pembelian', 'description' => 'Buku yang dibeli'],
            ['name' => 'Hibah', 'description' => 'Buku dari hibah'],
            ['name' => 'Sumbangan', 'description' => 'Buku dari sumbangan'],
            ['name' => 'Bantuan Pemerintah', 'description' => 'Buku dari bantuan pemerintah'],
        ];

        foreach ($sources as $source) {
            BookSource::create($source);
        }
    }
}