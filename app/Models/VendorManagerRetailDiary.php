<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailDiary extends Model
{
    protected $table = 'b0022_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'closed_flag', 'severity'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
