<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailParty extends Model
{
    protected $table = 'b0022_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'external_ref', 'source_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}
