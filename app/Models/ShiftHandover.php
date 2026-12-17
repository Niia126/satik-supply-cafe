<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShiftHandover extends Model
{
    use HasFactory;

    protected $fillable = [
        'outlet_id',
        'barista_id',
        'handover_date',
        'shift_name',
        'handover_time',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'handover_date' => 'date',
            'handover_time' => 'datetime',
        ];
    }

    public function barista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'barista_id');
    }

    public function stockItems(): HasMany
    {
        return $this->hasMany(ShiftStockItem::class, 'handover_id');
    }
}