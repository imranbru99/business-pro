<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProSupply extends Model
{
    protected $table = 'b0982_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'contact_name', 'tax_number', 'currency_code'];

    protected $casts = [];
}
