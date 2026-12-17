<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_stock_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handover_id')->constrained('shift_handovers')->cascadeOnDelete();
            $table->unsignedBigInteger('ingredient_id')->nullable()->index();
            $table->decimal('system_stock', 10, 2)->default(0);
            $table->decimal('physical_stock', 10, 2)->default(0);
            $table->decimal('difference', 10, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_stock_items');
    }
};