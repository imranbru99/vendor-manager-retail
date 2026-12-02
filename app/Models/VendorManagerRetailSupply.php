<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailSupply extends Model
{
    protected $table = 'b0022_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'contact_name', 'contract_until', 'quality_ok'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
