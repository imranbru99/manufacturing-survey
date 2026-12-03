<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveyParty extends Model
{
    protected $table = 'b0216_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'priority_band', 'location_name', 'external_ref'];

    protected $casts = [];
}
