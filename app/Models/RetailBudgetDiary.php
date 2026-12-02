<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetDiary extends Model
{
    protected $table = 'b0030_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'entry_body', 'witness_name', 'next_step'];

    protected $casts = ['happened_at' => 'datetime'];
}
