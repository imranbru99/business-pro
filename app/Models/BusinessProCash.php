<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProCash extends Model
{
    protected $table = 'b0982_cash';

    protected $fillable = ['money_title', 'payer_name', 'method_name', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['receipt_sent' => 'boolean'];
}
