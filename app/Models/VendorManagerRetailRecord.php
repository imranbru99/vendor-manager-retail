<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailRecord extends Model
{
    protected $table = 'b0022_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'reference_code', 'sequence_no'];

    protected $casts = ['shelf_price' => 'decimal:2'];
}
