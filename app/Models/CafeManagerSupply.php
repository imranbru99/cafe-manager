<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeManagerSupply extends Model
{
    protected $table = 'b0885_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'currency_code', 'last_cost', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
