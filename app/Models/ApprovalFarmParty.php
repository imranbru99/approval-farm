<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmParty extends Model
{
    protected $table = 'b0527_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
