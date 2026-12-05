<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $categories = [
            ['nama_kategori' => 'Uang Saku', 'jenis' => 'pemasukan'],
            ['nama_kategori' => 'Beasiswa', 'jenis' => 'pemasukan'],
            ['nama_kategori' => 'Gaji Part-time', 'jenis' => 'pemasukan'],
            ['nama_kategori' => 'Lainnya', 'jenis' => 'pemasukan'],
            ['nama_kategori' => 'Makan', 'jenis' => 'pengeluaran'],
            ['nama_kategori' => 'Transportasi', 'jenis' => 'pengeluaran'],
            ['nama_kategori' => 'Kos dan Tagihan', 'jenis' => 'pengeluaran'],
            ['nama_kategori' => 'Pendidikan', 'jenis' => 'pengeluaran'],
            ['nama_kategori' => 'Hiburan', 'jenis' => 'pengeluaran'],
            ['nama_kategori' => 'Lainnya', 'jenis' => 'pengeluaran'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insertOrIgnore($category);
        }
    }

    public function down(): void
    {
        DB::table('categories')->whereIn('nama_kategori', [
            'Uang Saku', 'Beasiswa', 'Gaji Part-time', 'Lainnya',
            'Makan', 'Transportasi', 'Kos dan Tagihan', 'Pendidikan', 'Hiburan',
        ])->delete();
    }
};
