<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create admin user
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@universalpos.test',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Default categories
        $categories = [
            'Beras', 'Minyak Goreng', 'Gula', 'Telur', 'Mie Instan',
            'Tepung', 'Bumbu Dapur', 'Minuman', 'Sabun & Deterjen',
            'Gas Elpiji', 'Snack', 'Rokok', 'Susu', 'Perlengkapan', 'Lainnya',
        ];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // Default units
        $units = [
            'Kg', 'Liter', 'Pcs', 'Dus', 'Renteng',
            'Botol', 'Butir', 'Sak', 'Kaleng', 'Box', 'Sachet', 'Bungkus',
        ];
        foreach ($units as $unit) {
            Unit::create(['name' => $unit]);
        }

        // Default store settings
        Setting::set('store_name', 'Toko Retail Jaya');
        Setting::set('store_address', 'Jl. Raya Makmur No. 123');
        Setting::set('store_phone', '0812-3456-7890');
        Setting::set('paper_size', '58');

        // Seed products & transactions
        $this->call([
            ProductSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
