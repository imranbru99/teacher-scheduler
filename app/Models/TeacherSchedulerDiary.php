<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSchedulerDiary extends Model
{
    protected $table = 'b0345_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'severity', 'attachment_ref', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
