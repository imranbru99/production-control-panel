<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelDiary extends Model
{
    protected $table = 'b0201_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'witness_name', 'attachment_ref', 'next_step', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
