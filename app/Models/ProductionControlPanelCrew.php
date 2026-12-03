<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelCrew extends Model
{
    protected $table = 'b0201_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'hours_week', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
