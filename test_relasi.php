<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Users: " . \App\Models\User::count() . PHP_EOL;
echo "Categories: " . \App\Models\Category::count() . PHP_EOL;
echo "Products: " . \App\Models\Product::count() . PHP_EOL;
echo "ShiftHandovers: " . \App\Models\ShiftHandover::count() . PHP_EOL;
echo "ShiftStockItems: " . \App\Models\ShiftStockItem::count() . PHP_EOL;

$cat = \App\Models\Category::with('products')->first();
if ($cat) {
    echo "Kategori: " . $cat->name . " | Jumlah Produk: " . $cat->products->count() . PHP_EOL;
}

$prod = \App\Models\Product::with('category')->first();
if ($prod) {
    echo "Produk: " . $prod->name . " | Kategori: " . ($prod->category->name ?? '-') . PHP_EOL;
}

$ho = \App\Models\ShiftHandover::with(['barista', 'stockItems'])->first();
if ($ho) {
    echo "Shift: " . $ho->shift_name . " | Barista: " . ($ho->barista->name ?? '-') . " | Item Stok: " . $ho->stockItems->count() . PHP_EOL;
}