<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerParty extends Model
{
    protected $table = 'b0345_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'account_name', 'phone_no'];

    protected $casts = ['enrolled_on' => 'date'];
}
