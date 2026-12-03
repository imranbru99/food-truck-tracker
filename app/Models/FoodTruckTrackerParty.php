<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerParty extends Model
{
    protected $table = 'b0886_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'tax_amount', 'approved_flag'];

    protected $casts = ['open_balance' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
