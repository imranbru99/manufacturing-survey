<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveySupply extends Model
{
    protected $table = 'b0216_supply';

    protected $fillable = ['item_name', 'pack_qty', 'min_order', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
