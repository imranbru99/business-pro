<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProParty extends Model
{
    protected $table = 'b0982_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'money_amount', 'source_name', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
