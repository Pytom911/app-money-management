<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsMovement extends Model
{
    public const TYPE_ALLOCATION_BASE = 'allocation_base';
    public const TYPE_ALLOCATION_EXTRA = 'allocation_extra';
    public const TYPE_SWEEP_JAJAN = 'sweep_jajan';
    public const TYPE_SWEEP_KEBUTUHAN_POKOK = 'sweep_kebutuhan_pokok';
    public const TYPE_SWEEP_INVESTASI = 'sweep_investasi';

    protected $fillable = [
        'transfer_id',
        'source_transfer_id',
        'type',
        'source_category',
        'amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function sourceTransfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class, 'source_transfer_id');
    }
}
