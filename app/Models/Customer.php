<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $primaryKey = 'cust_id';

    protected $fillable = [
        'name',
        'address',
    ];

    public function meters(): HasMany
    {
        return $this->hasMany(Meter::class, 'cust_id', 'cust_id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'cust_id', 'cust_id');
    }

    public function latestBill()
    {
        return $this->hasOne(Bill::class, 'cust_id', 'cust_id')->latestOfMany('date');
    }
}
