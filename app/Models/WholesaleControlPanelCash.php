<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelCash extends Model
{
    protected $table = 'b0806_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'issued_on', 'tax_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
