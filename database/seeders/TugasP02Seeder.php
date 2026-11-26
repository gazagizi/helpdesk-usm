<?php

namespace Database\Seeders;

use App\Models\{User, Category, Ticket};
use Illuminate\Database\Seeder;

class TugasP02Seeder extends Seeder
{
    public function run(): void
    {
        // Pemilik dicari lewat email, bukan ID, supaya tidak bergantung urutan data.
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $bima = User::where('email', 'bima@example.test')->firstOrFail();

        $kategori = Category::firstOrCreate(['name' => 'Layanan Akademik Digital']);

        Ticket::updateOrCreate(
            ['title' => 'Nilai di portal akademik belum muncul', 'user_id' => $alya->id],
            ['category_id' => $kategori->id,
             'description' => 'Nilai mata kuliah semester ini belum tampil di portal akademik.',
             'priority' => 'high',
             'status' => 'open']
        );

        Ticket::updateOrCreate(
            ['title' => 'Jadwal kuliah online tidak bisa dibuka', 'user_id' => $bima->id],
            ['category_id' => $kategori->id,
             'description' => 'Halaman jadwal kuliah online menampilkan error saat dibuka.',
             'priority' => 'medium',
             'status' => 'open']
        );
    }
}
