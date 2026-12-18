<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CATEGORIES WITH PRODUCTS COUNT ===\n";
foreach (App\Models\Category::withCount('products')->get() as $category) {
    echo $category->id . ' | ' . $category->name . ' | products_count: ' . $category->products_count . "\n";
}

echo "\n=== SHIFT HANDOVERS WITH BARISTA & STOCK ITEMS ===\n";
foreach (App\Models\ShiftHandover::with(['barista', 'stockItems'])->get() as $handover) {
    $baristaName = optional($handover->barista)->name ?? '-';
    echo $handover->id . ' | ' . $handover->shift_name . ' | barista: ' . $baristaName . ' | stock_items: ' . $handover->stockItems->count() . "\n";
}