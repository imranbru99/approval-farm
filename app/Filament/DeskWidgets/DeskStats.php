<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalFarmRecord;
use App\Models\ApprovalFarmParty;
use App\Models\ApprovalFarmCash;
use App\Models\ApprovalFarmCrew;
use App\Models\ApprovalFarmSupply;
use App\Models\ApprovalFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Farm', (string) ApprovalFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Farm', (string) ApprovalFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorpost', (string) ApprovalFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) ApprovalFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Farm', (string) ApprovalFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorpost', (string) ApprovalFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
