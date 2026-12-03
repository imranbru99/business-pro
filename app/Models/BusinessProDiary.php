<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProDiary extends Model
{
    protected $table = 'b0982_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'entry_body', 'attachment_ref', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
