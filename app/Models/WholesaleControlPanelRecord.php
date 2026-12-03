<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelRecord extends Model
{
    protected $table = 'b0806_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'quantity_count', 'window_start', 'tax_amount'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
