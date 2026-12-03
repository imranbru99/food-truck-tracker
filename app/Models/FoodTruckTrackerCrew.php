<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerCrew extends Model
{
    protected $table = 'b0886_crew';

    protected $fillable = ['phone_no', 'active_crew', 'station_name', 'skill_name', 'badge_code', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
