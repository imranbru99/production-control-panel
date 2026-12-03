<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProductionControlPanelRecord;
use App\Models\ProductionControlPanelParty;
use App\Models\ProductionControlPanelCash;
use App\Models\ProductionControlPanelCrew;
use App\Models\ProductionControlPanelSupply;
use App\Models\ProductionControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Production Control Panel', (string) ProductionControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Production Control Panel', (string) ProductionControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Northforge', (string) ProductionControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) ProductionControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Production Control Panel', (string) ProductionControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northforge', (string) ProductionControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
