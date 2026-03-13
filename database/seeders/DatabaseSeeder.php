<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'min',
            'password' => '123', 
            'email' => 'admin@gmail.com',
            'nama_lengkap' => 'admin',
            'alamat' => 'malang',
            'role' => 'admin'
        ]);
    }
}