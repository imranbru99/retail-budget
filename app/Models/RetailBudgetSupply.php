<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetSupply extends Model
{
    protected $table = 'b0030_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'last_cost', 'next_delivery', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
