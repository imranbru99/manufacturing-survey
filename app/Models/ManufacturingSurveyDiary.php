<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveyDiary extends Model
{
    protected $table = 'b0216_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'witness_name', 'public_flag', 'next_step', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
