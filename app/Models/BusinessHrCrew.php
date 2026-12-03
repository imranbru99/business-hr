<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHrCrew extends Model
{
    protected $table = 'b0925_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'phone_no', 'active_crew', 'station_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
