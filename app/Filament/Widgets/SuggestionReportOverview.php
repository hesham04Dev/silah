<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Suggestion;
use App\Models\Report;
use App\Models\Perk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Carbon\Carbon;

class SuggestionReportOverview extends BaseWidget
{
    protected static ?int $sort = 2;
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
                ->description($filter === 'monthly' ? ___('This Month') : ___('This Year'))
                ->label(___('new_suggestions'))
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color('primary'),

            Stat::make('Active Reports', Report::where('created_at', '>=', $startDate)->whereIn('status',['open','investigating'])->count())
                ->description(___('status_open_or_investigating'))
                ->label(___("active_reports"))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make('New Perks', Perk::where('created_at', '>=', $startDate)->count())
            ->label(___("new_perks"))
    
        ];
    }
}