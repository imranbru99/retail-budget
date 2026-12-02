<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetParty extends Model
{
    protected $table = 'b0030_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'contact_name', 'money_amount'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
