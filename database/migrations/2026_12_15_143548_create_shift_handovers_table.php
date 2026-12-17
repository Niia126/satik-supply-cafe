<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_handovers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outlet_id')->nullable()->index();
            $table->foreignId('barista_id')->constrained('users')->cascadeOnDelete();
            $table->date('handover_date');
            $table->string('shift_name', 50);
            $table->dateTime('handover_time');
            $table->text('notes')->nullable();
            $table->string('status', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_handovers');
    }
};