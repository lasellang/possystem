<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Account;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users
        $admin = User::firstOrCreate([
            'email' => 'admin@pos.com'
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $cashier = User::firstOrCreate([
            'email' => 'kasir@pos.com'
        ], [
            'name' => 'Staff Kasir',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // 2. Create Accounts (Rekening)
        $cashAcc = Account::firstOrCreate(['name' => 'Kas Tunai'], [
            'type' => 'cash', 'balance' => 0, 'account_number' => '-'
        ]);
        
        $bankAcc = Account::firstOrCreate(['name' => 'Bank BCA'], [
            'type' => 'bank', 'balance' => 0, 'account_number' => '1234567890'
        ]);

        // 3. Create Categories
        $catFood = Category::create(['name' => 'Makanan', 'slug' => 'makanan', 'description' => 'Aneka makanan berat dan ringan']);
        $catDrink = Category::create(['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Aneka minuman dingin dan panas']);
        $catSnack = Category::create(['name' => 'Snack', 'slug' => 'snack', 'description' => 'Camilan kemasan']);

        // 4. Create Products
        $products = [
            [
                'category_id' => $catFood->id,
                'code' => 'P001',
                'name' => 'Nasi Goreng Spesial',
                'buy_price' => 12000,
                'sell_price' => 25000,
                'stock' => 50,
                'unit' => 'porsi'
            ],
            [
                'category_id' => $catDrink->id,
                'code' => 'P002',
                'name' => 'Es Teh Manis',
                'buy_price' => 2000,
                'sell_price' => 5000,
                'stock' => 100,
                'unit' => 'cup'
            ],
            [
                'category_id' => $catDrink->id,
                'code' => 'P003',
                'name' => 'Kopi Susu Gula Aren',
                'buy_price' => 8000,
                'sell_price' => 18000,
                'stock' => 30,
                'unit' => 'cup'
            ],
            [
                'category_id' => $catSnack->id,
                'code' => 'P004',
                'name' => 'Keripik Singkong',
                'buy_price' => 5000,
                'sell_price' => 10000,
                'stock' => 20,
                'unit' => 'bks'
            ],
        ];

        foreach ($products as $p) {
            $product = Product::create($p);
            
            // Catat Initial Stock Movement
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $admin->id,
                'type' => 'in',
                'quantity' => $p['stock'],
                'current_stock' => $p['stock'],
                'reference' => 'INITIAL',
                'note' => 'Stok awal sistem'
            ]);
        }
    }
}