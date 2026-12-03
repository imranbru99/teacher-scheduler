<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerSupply extends Model
{
    protected $table = 'b0345_supply';

    protected $fillable = ['contact_name', 'warehouse_name', 'tax_number', 'pack_qty', 'last_cost', 'lead_days'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
