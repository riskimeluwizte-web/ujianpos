<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Opsi 1: Pakai Factory (Paling Cepat & Otomatis)
        \App\Models\Supplier::factory(100)->create();
        \App\Models\Sales::factory(200)->create();

        /*
        Opsi 2: Jika kamu sudah membuat file SuppliersSeeder & SalesSeeder secara manual,
        gunakan baris di bawah ini dan hapus baris factory di atas:

        $this->call([
            SuppliersSeeder::class,
            SalesSeeder::class,
        ]);
        */
    }
}
