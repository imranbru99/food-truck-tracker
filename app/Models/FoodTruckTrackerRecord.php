<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerRecord extends Model
{
    protected $table = 'b0886_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'reference_code', 'channel_name', 'window_end'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime'];
}
