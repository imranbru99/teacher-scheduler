<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerCash extends Model
{
    protected $table = 'b0345_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'money_note', 'issued_on', 'paid_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
