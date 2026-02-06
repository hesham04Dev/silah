<?php

namespace App\Livewire;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuggestionReportOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            //
        ];
    }
}


namespace App\Filament\Widgets;

use App\Models\Suggestion;
use App\Models\Report;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class SuggestionReportOverview extends BaseWidget
{
    // This allows the widget to listen to the filter form on the page
    protected function getStats(): array
    {
        // Get the filter from the page (we'll set this up in step 2)
        $filter = $this->filters['activeFilter'] ?? 'yearly';

        $startDate = ($filter === 'monthly') 
            ? now()->startOfMonth() 
            : now()->startOfYear();

        return [
            Stat::make('New Suggestions', Suggestion::where('created_at', '>=', $startDate)->count())
                ->description($filter === 'monthly' ? 'This Month' : 'This Year')
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color('primary'),

            Stat::make('Active Reports', Report::where('created_at', '>=', $startDate)->count())
                ->description('Status: Open/Investigating')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}