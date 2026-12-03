<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessHrRecord;
use App\Models\BusinessHrParty;
use App\Models\BusinessHrCash;
use App\Models\BusinessHrCrew;
use App\Models\BusinessHrSupply;
use App\Models\BusinessHrDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business HR', (string) BusinessHrRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business HR', (string) BusinessHrParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftpoint', (string) BusinessHrCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) BusinessHrCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business HR', (string) BusinessHrSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftpoint', (string) BusinessHrDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
