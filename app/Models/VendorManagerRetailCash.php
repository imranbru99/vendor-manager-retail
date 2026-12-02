<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailCash extends Model
{
    protected $table = 'b0022_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'money_state', 'reference_code', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
