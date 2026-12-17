<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Allocation extends Model
{
    public const CATEGORY_JAJAN = 'jajan';
    public const CATEGORY_INVESTASI = 'investasi';
    public const CATEGORY_KEBUTUHAN_POKOK = 'kebutuhan_pokok';
    public const CATEGORY_TABUNGAN = 'tabungan';

    protected $fillable = [
        'transfer_id',
        'category',
        'allocated_amount',
        'swept_out_amount',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'integer',
            'swept_out_amount' => 'integer',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getSpentAmountAttribute(): int
    {
        return (int) $this->transactions()->sum('amount');
    }

    public function getRemainingAmountAttribute(): int
    {
        return $this->allocated_amount - $this->swept_out_amount - $this->spent_amount;
    }
}
