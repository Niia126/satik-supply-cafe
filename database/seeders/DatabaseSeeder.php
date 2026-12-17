<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShiftHandover;
use App\Models\ShiftStockItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@satiksupply.id'],
            [
                'outlet_id' => 1,
                'name' => 'Owner Satik Supply',
                'password' => Hash::make('SatikOwner2026!'),
                'role' => 'owner',
                'pin_code' => '123456',
                'commission_rate' => 5.00,
            ]
        );

        User::updateOrCreate(
            ['email' => 'headbarista@satiksupply.id'],
            [
                'outlet_id' => 1,
                'name' => 'Head Barista Onekore',
                'password' => Hash::make('SatikHead2026!'),
                'role' => 'head barista',
                'pin_code' => '112233',
                'commission_rate' => 3.50,
            ]
        );

        $barista = User::updateOrCreate(
            ['email' => 'barista@satiksupply.id'],
            [
                'outlet_id' => 1,
                'name' => 'Barista Onekore',
                'password' => Hash::make('SatikBarista2026!'),
                'role' => 'barista',
                'pin_code' => '654321',
                'commission_rate' => 2.50,
            ]
        );

        $categoriesData = [
            ['name' => 'Black', 'slug' => 'black', 'icon' => 'coffee'],
            ['name' => 'White', 'slug' => 'white', 'icon' => 'cup-soda'],
            ['name' => 'Non Coffee', 'slug' => 'non-coffee', 'icon' => 'glass-water'],
            ['name' => 'Tea', 'slug' => 'tea', 'icon' => 'leaf'],
            ['name' => 'Food & Snack', 'slug' => 'food-snack', 'icon' => 'utensils'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $productsData = [
            ['category' => 'black', 'name' => 'Espresso', 'description' => 'Ekstraksi murni biji kopi lokal Ende Flores dengan crema tebal dan karakter bold.', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/espresso.jpg', 'is_best_seller' => false],
            ['category' => 'black', 'name' => 'Americano', 'description' => 'Shot espresso dipadukan air panas atau es untuk rasa kopi yang bersih dan ringan.', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/americano.jpg', 'is_best_seller' => true],
            ['category' => 'black', 'name' => 'Long Black', 'description' => 'Espresso dituangkan di atas air agar crema tetap terjaga dengan aroma kopi kuat.', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/long-black.jpg', 'is_best_seller' => false],
            ['category' => 'black', 'name' => 'Flores Filter Brew', 'description' => 'Seduhan manual biji kopi Flores dengan karakter rasa jernih di Jl. Rambutan, Onekore, Ende.', 'selling_price' => 26000, 'is_available' => true, 'image' => 'images/products/flores-filter-brew.jpg', 'is_best_seller' => true],

            ['category' => 'white', 'name' => 'Kopi Susu Satik', 'description' => 'Kopi susu signature Satik Supply dengan perpaduan espresso, susu, dan manis yang pas sehari-hari.', 'selling_price' => 22000, 'is_available' => true, 'image' => 'images/products/kopi-susu-satik.jpg', 'is_best_seller' => true],
            ['category' => 'white', 'name' => 'Cappuccino', 'description' => 'Perpaduan seimbang antara espresso, susu steam, dan busa susu lembut.', 'selling_price' => 23000, 'is_available' => true, 'image' => 'images/products/cappuccino.jpg', 'is_best_seller' => false],
            ['category' => 'white', 'name' => 'Cafe Latte', 'description' => 'Kopi susu bertekstur creamy dan lembut yang nyaman diminum pagi maupun malam.', 'selling_price' => 23000, 'is_available' => true, 'image' => 'images/products/cafe-latte.jpg', 'is_best_seller' => false],
            ['category' => 'white', 'name' => 'Caramel Latte', 'description' => 'Latte lembut dengan sentuhan karamel manis gurih yang berpadu halus dengan kopi.', 'selling_price' => 27000, 'is_available' => true, 'image' => 'images/products/caramel-latte.jpg', 'is_best_seller' => true],

            ['category' => 'non-coffee', 'name' => 'Chocolate Signature', 'description' => 'Minuman cokelat pekat dan menenangkan untuk bersantai tanpa kafein kopi.', 'selling_price' => 22000, 'is_available' => true, 'image' => 'images/products/chocolate-signature.jpg', 'is_best_seller' => true],
            ['category' => 'non-coffee', 'name' => 'Matcha Latte', 'description' => 'Perpaduan bubuk matcha dan susu yang creamy dengan rasa khas.', 'selling_price' => 26000, 'is_available' => true, 'image' => 'images/products/matcha-latte.jpg', 'is_best_seller' => false],

            ['category' => 'tea', 'name' => 'Lemon Tea', 'description' => 'Teh segar dengan perasan lemon yang ringan untuk menyegarkan tenggorokan.', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/lemon-tea.jpg', 'is_best_seller' => false],
            ['category' => 'tea', 'name' => 'Lychee Tea', 'description' => 'Teh dingin beraroma buah leci yang manis segar.', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/lychee-tea.jpg', 'is_best_seller' => false],

            ['category' => 'food-snack', 'name' => 'Kentang Goreng', 'description' => 'Kentang goreng renyah di luar dan lembut di dalam, pas sebagai teman ngobrol.', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/kentang-goreng.jpg', 'is_best_seller' => true],
            ['category' => 'food-snack', 'name' => 'Pisang Goreng', 'description' => 'Camilan pisang goreng hangat dengan tekstur gurih manis untuk teman kopi.', 'selling_price' => 16000, 'is_available' => true, 'image' => 'images/products/pisang-goreng.jpg', 'is_best_seller' => false],
            ['category' => 'food-snack', 'name' => 'Rice Bowl Ayam Sambal', 'description' => 'Nasi hangat dengan potongan ayam gurih dan sambal pedas segar.', 'selling_price' => 28000, 'is_available' => true, 'image' => 'images/products/rice-bowl-ayam-sambal.jpg', 'is_best_seller' => false],
        ];

        foreach ($productsData as $item) {
            $category = $categories[$item['category']];
            Product::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                ],
                [
                    'outlet_id' => 1,
                    'description' => $item['description'],
                    'selling_price' => $item['selling_price'],
                    'is_available' => $item['is_available'],
                    'image' => $item['image'],
                    'is_best_seller' => $item['is_best_seller'],
                ]
            );
        }

        $handover = ShiftHandover::firstOrCreate(
            [
                'barista_id' => $barista->id,
                'handover_date' => now()->toDateString(),
                'shift_name' => 'Pagi',
            ],
            [
                'outlet_id' => 1,
                'handover_time' => now(),
                'notes' => 'Mesin espresso normal, grinder terkalibrasi baik, stok bahan baku aman.',
                'status' => 'completed',
            ]
        );

        $stockItems = [
            ['ingredient_id' => 1, 'system_stock' => 5.00, 'physical_stock' => 4.80, 'difference' => -0.20, 'note' => 'House Blend Beans (kg) - kalibrasi pagi'],
            ['ingredient_id' => 2, 'system_stock' => 12.00, 'physical_stock' => 12.00, 'difference' => 0.00, 'note' => 'Fresh Milk (liter) - stok aman'],
            ['ingredient_id' => 3, 'system_stock' => 6.00, 'physical_stock' => 5.50, 'difference' => -0.50, 'note' => 'Kentang Beku (pack) - pemakaian shift pagi'],
        ];

        foreach ($stockItems as $stock) {
            ShiftStockItem::firstOrCreate(
                [
                    'handover_id' => $handover->id,
                    'ingredient_id' => $stock['ingredient_id'],
                ],
                [
                    'system_stock' => $stock['system_stock'],
                    'physical_stock' => $stock['physical_stock'],
                    'difference' => $stock['difference'],
                    'note' => $stock['note'],
                ]
            );
        }
    }
}