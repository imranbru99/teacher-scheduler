<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerRecord extends Model
{
    protected $table = 'b0345_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'quantity_count', 'tax_amount', 'approved_flag'];

    protected $casts = ['fee_balance' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
