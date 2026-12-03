<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveyRecord extends Model
{
    protected $table = 'b0216_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'due_on', 'priority_band', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
