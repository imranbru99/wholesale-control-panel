<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleControlPanelRecord;
use App\Models\WholesaleControlPanelParty;
use App\Models\WholesaleControlPanelCash;
use App\Models\WholesaleControlPanelCrew;
use App\Models\WholesaleControlPanelSupply;
use App\Models\WholesaleControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Control Panel', (string) WholesaleControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Control Panel', (string) WholesaleControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightdock', (string) WholesaleControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) WholesaleControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Control Panel', (string) WholesaleControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightdock', (string) WholesaleControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
