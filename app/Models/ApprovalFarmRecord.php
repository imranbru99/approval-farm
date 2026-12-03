<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmRecord extends Model
{
    protected $table = 'b0527_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'balance_due', 'renewal_on', 'source_name'];

    protected $casts = ['irrigated' => 'boolean', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
