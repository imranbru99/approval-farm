<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmCrew extends Model
{
    protected $table = 'b0527_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'active_crew', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
