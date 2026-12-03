<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingSurveyCash extends Model
{
    protected $table = 'b0216_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'paid_amount', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
