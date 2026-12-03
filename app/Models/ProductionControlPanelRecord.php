<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionControlPanelRecord extends Model
{
    protected $table = 'b0201_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'owner_name', 'priority_band', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
