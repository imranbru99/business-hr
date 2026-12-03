<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHrSupply extends Model
{
    protected $table = 'b0925_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'preferred', 'contract_until', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
