<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerCash extends Model
{
    protected $table = 'b0886_cash';

    protected $fillable = ['reference_code', 'money_note', 'net_amount', 'paid_amount', 'method_name', 'money_state'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
