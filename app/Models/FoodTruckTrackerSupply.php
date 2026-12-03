<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerSupply extends Model
{
    protected $table = 'b0886_supply';

    protected $fillable = ['contact_name', 'warehouse_name', 'supply_note', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
