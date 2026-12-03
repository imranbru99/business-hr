<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHrRecord extends Model
{
    protected $table = 'b0925_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'quantity_count', 'window_end', 'external_ref'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime'];
}
