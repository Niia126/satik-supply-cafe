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
            ['name' => 'Signature Drinks', 'slug' => 'signature-drinks', 'icon' => 'sparkles'],
            ['name' => 'Black', 'slug' => 'black', 'icon' => 'coffee'],
            ['name' => 'White', 'slug' => 'white', 'icon' => 'cup-soda'],
            ['name' => 'Sweet Latte', 'slug' => 'sweet-latte', 'icon' => 'milk'],
            ['name' => 'Tasty Latte', 'slug' => 'tasty-latte', 'icon' => 'star'],
            ['name' => 'Non Coffee', 'slug' => 'non-coffee', 'icon' => 'leaf'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $productsData = [
            // Signature Drinks (Best Seller) — Takeaway +IDR 2.000, Tumbler sendiri harga normal
            ['category' => 'signature-drinks', 'name' => 'Shaken Sunset', 'description' => 'Jeruk segar, mint sejuk, dan kopi dengan sentuhan krim lembut. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/shaken-sunset.jpg', 'is_best_seller' => true],
            ['category' => 'signature-drinks', 'name' => 'Youcoffee', 'description' => 'Citrus segar berpadu kopi arabika dengan sensasi soda dan foam tebal. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/youcoffee.jpg', 'is_best_seller' => true],
            ['category' => 'signature-drinks', 'name' => 'Keli', 'description' => 'Cokelat dan cnartoon yang manis, berpadu oat milk lembut dan espresso. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 35000, 'is_available' => true, 'image' => 'images/products/keli.jpg', 'is_best_seller' => true],
            ['category' => 'signature-drinks', 'name' => 'Mutu', 'description' => 'Matcha earthy dan pandan harum, berpadu oat milk lembut dan espresso. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 35000, 'is_available' => true, 'image' => 'images/products/mutu.jpg', 'is_best_seller' => true],
            ['category' => 'signature-drinks', 'name' => 'Mont Blanc', 'description' => 'Perpaduan rasa kopi, krim, berstodar, dan japuk yang segar. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 35000, 'is_available' => true, 'image' => 'images/products/mont-blanc.jpg', 'is_best_seller' => true],

            // Black (Harga dasar Classic)
            ['category' => 'black', 'name' => 'Espresso (Classic)', 'description' => 'Hot Only — Classic 15.000 | Premium 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/espresso.jpg', 'is_best_seller' => false],
            ['category' => 'black', 'name' => 'Americano (Classic)', 'description' => 'Classic 15.000 | Premium 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/americano.jpg', 'is_best_seller' => false],
            ['category' => 'black', 'name' => 'Filtered Coffee (Classic)', 'description' => 'Classic 18.000 | Premium 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/filtered-coffee.jpg', 'is_best_seller' => false],

            // White (Harga dasar Classic)
            ['category' => 'white', 'name' => 'Latte (Classic)', 'description' => 'Classic 23.000 | Premium 35.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 23000, 'is_available' => true, 'image' => 'images/products/latte.jpg', 'is_best_seller' => false],
            ['category' => 'white', 'name' => 'Cappuccino (Classic)', 'description' => 'Hot Only — Classic 20.000 | Premium 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/cappuccino.jpg', 'is_best_seller' => false],
            ['category' => 'white', 'name' => 'Flat White (Classic)', 'description' => 'Hot Only — Classic 18.000 | Premium 28.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/flat-white.jpg', 'is_best_seller' => false],
            ['category' => 'white', 'name' => 'Dirty Latte (Classic)', 'description' => 'Iced Only — Classic 20.000 | Premium 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/dirty-latte.jpg', 'is_best_seller' => false],

            // Sweet Latte (Harga dasar Bold)
            ['category' => 'sweet-latte', 'name' => 'Pasti Pass (Bold)', 'description' => 'Bold 15.000 | Strong 20.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/pasti-pass.jpg', 'is_best_seller' => false],
            ['category' => 'sweet-latte', 'name' => 'Kopi Pandan (Bold)', 'description' => 'Bold 18.000 | Strong 23.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 18000, 'is_available' => true, 'image' => 'images/products/kopi-pandan.jpg', 'is_best_seller' => false],
            ['category' => 'sweet-latte', 'name' => 'Kopi Kreami (Bold)', 'description' => 'Bold 20.000 | Strong 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/kopi-kreami.jpg', 'is_best_seller' => false],
            ['category' => 'sweet-latte', 'name' => 'Kopi Gula Sabu (Bold)', 'description' => 'Bold 20.000 | Strong 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/kopi-gula-sabu.jpg', 'is_best_seller' => false],
            ['category' => 'sweet-latte', 'name' => 'Kopi Kencang (Classic)', 'description' => 'Hot Only — Classic 20.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/kopi-kencang.jpg', 'is_best_seller' => false],

            // Tasty Latte (Harga dasar Bold)
            ['category' => 'tasty-latte', 'name' => 'Rose Latte (Bold)', 'description' => 'Bold 25.000 | Strong 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/rose-latte.jpg', 'is_best_seller' => false],
            ['category' => 'tasty-latte', 'name' => 'Butterscotch Latte (Bold)', 'description' => 'Bold 25.000 | Strong 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/butterscotch-latte.jpg', 'is_best_seller' => false],
            ['category' => 'tasty-latte', 'name' => 'Cinnamon Latte (Bold)', 'description' => 'Bold 25.000 | Strong 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/cinnamon-latte.jpg', 'is_best_seller' => false],
            ['category' => 'tasty-latte', 'name' => 'Salted Caramel Latte (Bold)', 'description' => 'Bold 25.000 | Strong 30.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/salted-caramel-latte.jpg', 'is_best_seller' => false],

            // Non Coffee
            ['category' => 'non-coffee', 'name' => 'Lemon Tea', 'description' => 'IDR 15.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 15000, 'is_available' => true, 'image' => 'images/products/lemon-tea.jpg', 'is_best_seller' => false],
            ['category' => 'non-coffee', 'name' => 'Thai Tea Hijau', 'description' => 'IDR 20.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/thai-tea-hijau.jpg', 'is_best_seller' => false],
            ['category' => 'non-coffee', 'name' => 'Thai Tea Merah', 'description' => 'IDR 20.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 20000, 'is_available' => true, 'image' => 'images/products/thai-tea-merah.jpg', 'is_best_seller' => false],
            ['category' => 'non-coffee', 'name' => 'Matcha', 'description' => 'IDR 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/matcha.jpg', 'is_best_seller' => false],
            ['category' => 'non-coffee', 'name' => 'Chocolate', 'description' => 'IDR 25.000. (Takeaway +IDR 2.000; pakai tumbler sendiri harga normal)', 'selling_price' => 25000, 'is_available' => true, 'image' => 'images/products/chocolate.jpg', 'is_best_seller' => false],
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
            ['ingredient_id' => 3, 'system_stock' => 6.00, 'physical_stock' => 5.50, 'difference' => -0.50, 'note' => 'Oat Milk & Sirup (pack) - pemakaian shift pagi'],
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