<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Report;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class ReportChart extends ChartWidget
{
    // protected ?string $heading = 'Report Chart';

    public function getHeading(): string {
        return ___("reports_charts");
    }
   
    protected static ?int $sort = 5;
    

    protected function getData(): array
    {
        // Define the statuses you want to track
        $statuses = ['open', 'investigating', 'resolved'];
        
        // Define colors for each line
        $colors = [
            'open' => '#3b82f6',       // Blue
            'resolved' => '#22c55e',       // Green
            'investigating' => '#eab308', // Yellow
        ];

        $datasets = [];

        foreach ($statuses as $status) {
            $data = Trend::query(Report::where('status', $status))
                ->between(
                    start: now()->startOfYear(),
                    end: now()->endOfYear(),
                )
                ->perMonth()
                ->count();

            $datasets[] = [
                'label' => ___($status),
                'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                'borderColor' => $colors[$status],
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => [___('Jan'), ___('Feb'), ___('Mar'), ___('Apr'), ___('May'), 
        ___('Jun'), ___('Jul'), ___('Aug'), ___('Sep'), ___('Oct'), ___('Nov'), ___('Dec')],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
