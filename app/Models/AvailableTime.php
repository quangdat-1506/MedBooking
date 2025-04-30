<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailableTime extends Model
{
    protected $fillable = ['doctor_id', 'date', 'time', 'is_available'];
}
