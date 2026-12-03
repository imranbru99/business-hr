<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHrParty extends Model
{
    protected $table = 'b0925_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'reference_code', 'owner_name', 'quantity_count'];

    protected $casts = [];
}
