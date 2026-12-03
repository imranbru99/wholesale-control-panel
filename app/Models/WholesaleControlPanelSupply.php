<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleControlPanelSupply extends Model
{
    protected $table = 'b0806_supply';

    protected $fillable = ['sku_code', 'preferred', 'min_order', 'contract_until', 'quality_ok', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
