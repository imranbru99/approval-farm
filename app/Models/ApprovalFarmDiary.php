<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmDiary extends Model
{
    protected $table = 'b0527_diary';

    protected $fillable = ['entry_title', 'happened_at', 'closed_flag', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
