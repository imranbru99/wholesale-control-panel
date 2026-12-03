<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelDiary extends Model
{
    protected $table = 'b0806_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'entry_body', 'severity', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
