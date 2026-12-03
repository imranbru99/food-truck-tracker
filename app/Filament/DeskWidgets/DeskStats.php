<?php

namespace App\Filament\DeskWidgets;

use App\Models\FoodTruckTrackerRecord;
use App\Models\FoodTruckTrackerParty;
use App\Models\FoodTruckTrackerCash;
use App\Models\FoodTruckTrackerCrew;
use App\Models\FoodTruckTrackerSupply;
use App\Models\FoodTruckTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Food Truck Tracker', (string) FoodTruckTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Food Truck Tracker', (string) FoodTruckTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperhall', (string) FoodTruckTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) FoodTruckTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Food Truck Tracker', (string) FoodTruckTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperhall', (string) FoodTruckTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
