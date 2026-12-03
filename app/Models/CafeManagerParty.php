<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeManagerParty extends Model
{
    protected $table = 'b0885_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'window_start', 'tax_amount'];

    protected $casts = ['open_balance' => 'decimal:2', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
