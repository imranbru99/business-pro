<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProRecord extends Model
{
    protected $table = 'b0982_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'opened_on', 'handler_name', 'window_end'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'opened_on' => 'date', 'window_end' => 'datetime'];
}
