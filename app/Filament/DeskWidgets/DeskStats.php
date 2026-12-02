<?php

namespace App\Filament\DeskWidgets;

use App\Models\VendorManagerRetailRecord;
use App\Models\VendorManagerRetailParty;
use App\Models\VendorManagerRetailCash;
use App\Models\VendorManagerRetailCrew;
use App\Models\VendorManagerRetailSupply;
use App\Models\VendorManagerRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Vendor Manager Retail', (string) VendorManagerRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Vendor Manager Retail', (string) VendorManagerRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverlane', (string) VendorManagerRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) VendorManagerRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Vendor Manager Retail', (string) VendorManagerRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverlane', (string) VendorManagerRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
