<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meter extends Model
{
    protected $primaryKey = 'meter_id';

    protected $fillable = [
        'cust_id',
        'reading',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'cust_id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'meter_id', 'meter_id');
    }
}
