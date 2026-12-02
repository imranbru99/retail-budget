<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBudgetCrew extends Model
{
    protected $table = 'b0030_crew';

    protected $fillable = ['crew_name', 'role_title', 'active_crew', 'station_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
