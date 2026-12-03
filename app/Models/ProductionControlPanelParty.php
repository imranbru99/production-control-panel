<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelParty extends Model
{
    protected $table = 'b0201_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'opened_on', 'priority_band', 'tax_amount'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
