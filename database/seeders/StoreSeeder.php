<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Store Admin',
            'email' => 'admin@admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'John Customer',
            'email' => 'customer@customer',
            'password' => Hash::make('customer'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Devices and gadgets',
            'is_active' => true,
        ]);

        $books = Category::create([
            'name' => 'Books',
            'description' => 'Programming and IT books',
            'is_active' => true,
        ]);

        $laptop = Product::create([
            'name' => 'Laptop Pro 15',
            'description' => 'Lightweight laptop for developers.',
            'price' => 4999.99,
            'stock_quantity' => 10,
            'sku' => 'LAP-PRO-15',
            'is_active' => true,
        ]);

        $mouse = Product::create([
            'name' => 'Wireless Mouse',
            'description' => 'Ergonomic wireless mouse.',
            'price' => 89.99,
            'stock_quantity' => 50,
            'sku' => 'MOU-WLS-01',
            'is_active' => true,
        ]);

        $phpBook = Product::create([
            'name' => 'Mastering PHP',
            'description' => 'Advanced PHP programming guide.',
            'price' => 129.00,
            'stock_quantity' => 25,
            'sku' => 'BOOK-PHP-01',
            'is_active' => true,
        ]);

        $laptop->categories()->attach([$electronics->id => ['is_active' => true]]);
        $mouse->categories()->attach([$electronics->id => ['is_active' => true]]);
        $phpBook->categories()->attach([$books->id => ['is_active' => true]]);

        unset($admin);
    }
}
