<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFarmSupply extends Model
{
    protected $table = 'b0527_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['contract_until' => 'date'];
}
