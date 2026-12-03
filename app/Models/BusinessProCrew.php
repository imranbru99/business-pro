<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProCrew extends Model
{
    protected $table = 'b0982_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'phone_no', 'crew_note', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
