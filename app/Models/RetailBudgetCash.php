<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetCash extends Model
{
    protected $table = 'b0030_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'money_state', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
