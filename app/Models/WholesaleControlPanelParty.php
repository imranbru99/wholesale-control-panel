<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelParty extends Model
{
    protected $table = 'b0806_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'handler_name', 'approved_flag', 'renewal_on'];

    protected $casts = ['approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
