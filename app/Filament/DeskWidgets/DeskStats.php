<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingSurveyRecord;
use App\Models\ManufacturingSurveyParty;
use App\Models\ManufacturingSurveyCash;
use App\Models\ManufacturingSurveyCrew;
use App\Models\ManufacturingSurveySupply;
use App\Models\ManufacturingSurveyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Survey', (string) ManufacturingSurveyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Survey', (string) ManufacturingSurveyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldforge', (string) ManufacturingSurveyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) ManufacturingSurveyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Survey', (string) ManufacturingSurveySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldforge', (string) ManufacturingSurveyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
