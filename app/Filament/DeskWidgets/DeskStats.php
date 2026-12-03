<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeacherSchedulerRecord;
use App\Models\TeacherSchedulerParty;
use App\Models\TeacherSchedulerCash;
use App\Models\TeacherSchedulerCrew;
use App\Models\TeacherSchedulerSupply;
use App\Models\TeacherSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Teacher Scheduler', (string) TeacherSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Teacher Scheduler', (string) TeacherSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Sableandco', (string) TeacherSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) TeacherSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Teacher Scheduler', (string) TeacherSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sableandco', (string) TeacherSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
