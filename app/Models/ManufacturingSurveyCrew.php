<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveyCrew extends Model
{
    protected $table = 'b0216_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hours_week', 'station_name', 'badge_code', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
