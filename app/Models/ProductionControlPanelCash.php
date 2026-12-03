<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelCash extends Model
{
    protected $table = 'b0201_cash';

    protected $fillable = ['payer_name', 'issued_on', 'money_state', 'reference_code', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'approved_flag' => 'boolean'];
}
