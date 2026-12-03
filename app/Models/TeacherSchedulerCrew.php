<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerCrew extends Model
{
    protected $table = 'b0345_crew';

    protected $fillable = ['station_name', 'skill_name', 'review_on', 'badge_code', 'emergency_name', 'shift_name'];

    protected $casts = ['review_on' => 'date'];
}
