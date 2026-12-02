<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorManagerRetailCrew extends Model
{
    protected $table = 'b0022_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'station_name', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
