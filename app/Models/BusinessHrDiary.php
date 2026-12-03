<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHrDiary extends Model
{
    protected $table = 'b0925_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'follow_up_on', 'closed_flag', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
