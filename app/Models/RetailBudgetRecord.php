<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetRecord extends Model
{
    protected $table = 'b0030_record';

    protected $fillable = ['budget_name', 'period_label', 'planned_amt', 'variance_amt', 'owner_name', 'sequence_no'];

    protected $casts = ['planned_amt' => 'decimal:2', 'variance_amt' => 'decimal:2'];
}
