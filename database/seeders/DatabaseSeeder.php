<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'phone' => '+99361000000',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Seyran',
            'phone' => '+99362000000',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        Category::create(['name' => 'Futbolkalar']);
        Category::create(['name' => 'Aýakgaplar']);
        Category::create(['name' => 'Kurtkalar']);
        Category::create(['name' => 'Balaklar']);

        $this->call([
            ProductSeeder::class,
        ]);
    }
}