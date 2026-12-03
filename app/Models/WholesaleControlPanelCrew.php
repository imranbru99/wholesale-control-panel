<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelCrew extends Model
{
    protected $table = 'b0806_crew';

    protected $fillable = ['skill_name', 'badge_code', 'crew_note', 'shift_name', 'hours_week', 'active_crew'];

    protected $casts = ['active_crew' => 'boolean'];
}
