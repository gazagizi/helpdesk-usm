<?php

namespace Database\Seeders;

use App\Models\{User, Category, Ticket};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Lokal tetap Latihan-123!; di server online diganti lewat env DEMO_PASSWORD.
        $password = Hash::make(config('app.demo_password'));

        $alya = User::updateOrCreate(
            ['email' => 'alya@example.test'],
            ['name' => 'Alya Demo', 'password' => $password]
        );
        $bima = User::updateOrCreate(
            ['email' => 'bima@example.test'],
            ['name' => 'Bima Demo', 'password' => $password]
        );

        foreach (['Jaringan', 'Perangkat', 'Akun'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $categories = Category::orderBy('id')->get();

        for ($i = 1; $i <= 12; $i++) {
            $owner = $i <= 6 ? $alya : $bima;
            Ticket::updateOrCreate(
                ['title' => 'Gangguan fasilitas TI nomor '.$i,
                 'user_id' => $owner->id],
                ['category_id' => $categories[($i - 1) % 3]->id,
                 'description' => 'Simulasi gangguan untuk praktikum framework.',
                 'priority' => ['low', 'medium', 'high'][($i - 1) % 3],
                 'status' => 'open']
            );
        }
    }
}
