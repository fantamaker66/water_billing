<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    protected $primaryKey = 'bill_id';

    protected $fillable = [
        'cust_id',
        'meter_id',
        'amount',
        'date',
        'previous_reading',
        'current_reading',
        'rate_per_unit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'decimal:2',
            'previous_reading' => 'decimal:2',
            'current_reading' => 'decimal:2',
            'rate_per_unit' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'cust_id');
    }

    public function meter(): BelongsTo
    {
        return $this->belongsTo(Meter::class, 'meter_id', 'meter_id');
    }
}
