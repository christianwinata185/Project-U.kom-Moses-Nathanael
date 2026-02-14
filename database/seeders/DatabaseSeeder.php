<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'user@email.com'],
            [
                'name' => 'Tes User',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@email.com'],
            [
                'name' => 'Tes Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        Buku::firstOrCreate(
            ['judul' => 'Nikkys Life Journey'],
            [
                'penulis' => 'Nikky Sendiri',
                'penerbit' => 'Karmel Publisher, Co',
                'tahun_terbit' => '2026',
                'stok_tersedia' => 10,
            ]
        );

        Buku::firstOrCreate(
            ['judul' => 'Perjalanan Hidup OsesNath'],
            [
                'penulis' => 'OsesNath',
                'penerbit' => 'Karmel Publisher, Co',
                'tahun_terbit' => '2026',
                'stok_tersedia' => 1,
            ]
        );
    }
}
