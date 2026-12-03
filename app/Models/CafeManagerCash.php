<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeManagerCash extends Model
{
    protected $table = 'b0885_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'net_amount', 'tax_amount', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
