<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmCash extends Model
{
    protected $table = 'b0527_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'reference_code', 'currency_code', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
