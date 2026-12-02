<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionTrip extends Model
{
    protected $table = 'mission_trips';

    protected $fillable = ['team_name', 'city_sent', 'departs_on', 'funds_open', 'team_size', 'cleared', 'briefing'];

    protected $casts = ['departs_on' => 'date', 'funds_open' => 'decimal:2', 'cleared' => 'boolean'];
}
