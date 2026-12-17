<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftStockItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'handover_id',
        'ingredient_id',
        'system_stock',
        'physical_stock',
        'difference',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'system_stock' => 'decimal:2',
            'physical_stock' => 'decimal:2',
            'difference' => 'decimal:2',
        ];
    }

    public function handover(): BelongsTo
    {
        return $this->belongsTo(ShiftHandover::class, 'handover_id');
    }
}