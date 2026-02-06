<?php

namespace App\Filament\Widgets;

use App\Models\Suggestion;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class SuggestionChart extends ChartWidget
{
    protected static ?int $sort = 4;
    protected  ?string $heading = 'Suggestions by Status';

    protected function getData(): array
    {
        // Define the statuses you want to track
        $statuses = ['pending', 'rejected', 'done', 'planned'];
        
        // Define colors for each line
        $colors = [
            'pending' => '#3b82f6',       // Blue
            'rejected' => '#ef4444',   // Red
            'done' => '#22c55e',       // Green
            'planned' => '#eab308', // Yellow
        ];

        $datasets = [];

        foreach ($statuses as $status) {
            $data = Trend::query(Suggestion::where('status', $status))
                ->between(
                    start: now()->startOfYear(),
                    end: now()->endOfYear(),
                )
                ->perMonth()
                ->count();

            $datasets[] = [
                'label' => ucfirst($status),
                'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                'borderColor' => $colors[$status],
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}