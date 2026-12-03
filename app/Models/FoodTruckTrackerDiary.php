<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodTruckTrackerDiary extends Model
{
    protected $table = 'b0886_diary';

    protected $fillable = ['attachment_ref', 'cost_impact', 'next_step', 'follow_up_on', 'entry_body', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'follow_up_on' => 'date'];
}
