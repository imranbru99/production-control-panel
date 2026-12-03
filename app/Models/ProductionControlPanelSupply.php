<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelSupply extends Model
{
    protected $table = 'b0201_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'preferred', 'contact_name', 'tax_number'];

    protected $casts = ['preferred' => 'boolean'];
}
