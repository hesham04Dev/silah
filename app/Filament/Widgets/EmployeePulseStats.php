<?php

namespace App\Filament\Widgets;

use App\Models\SatisfactionMetric;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class EmployeePulseStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return auth()->user()->isAdmin() ? 4:2;
    }

    protected function getStats(): array
    {
        $userId = auth()->id();

        // --- 1. GLOBAL CALCULATIONS ---
        $globalStats = SatisfactionMetric::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN enps_score >= 9 THEN 1 ELSE 0 END) as promoters,
            SUM(CASE WHEN enps_score <= 6 THEN 1 ELSE 0 END) as detractors,
            AVG(mood_score) as avg_mood
        ')->first();

        $total = $globalStats->total ?? 0;
        $currentEnps = $total > 0
            ? round((($globalStats->promoters - $globalStats->detractors) / $total) * 100)
            : 0;

        // --- 2. PERSONAL CALCULATIONS ---
        $myStats = SatisfactionMetric::where('user_id', $userId)
            ->selectRaw('AVG(mood_score) as my_avg_mood, AVG(enps_score) as my_avg_enps')
            ->first();

        // dd(number_format($myStats->my_avg_enps ?? 0) ."/10");
        $stats = [];
        if (auth()->user()->isAdmin()) {
            $stats[] = Stat::make('company_enps', $currentEnps)
                ->label(___('company_enps'))
                ->description(___('Overall team loyalty'))
                ->descriptionIcon($currentEnps > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($this->getLastEnps()) // Dynamic trend
                ->color($currentEnps > 30 ? 'success' : 'warning');
            $stats[] = Stat::make('company_happiness', number_format($globalStats->avg_mood, 1).' / 5')
                ->description(___('Organization average'))
                ->label(___("company_happiness"))
                ->chart($this->getLastMood())
                ->color('info');
        }
        $stats[] = Stat::make('my_recommendation', (number_format($myStats->my_avg_enps ?? 0, 1)).' / 10')
            ->description(___('Your average loyalty score'))
            ->label(___("my_recommendation"))
            ->descriptionIcon('heroicon-m-user')
            
            ->chart($this->getMyLastEnps($userId))
            ->color('gray');

        $stats[] = Stat::make('my_happiness', number_format($myStats->my_avg_mood ?? 0, 1).' / 5')
            ->description(___('Your personal trend'))
            ->label(___("my_happiness"))
            ->descriptionIcon('heroicon-m-face-smile')
            
            ->chart($this->getMyLastMood($userId))
            ->color(function () use ($myStats) {
                return ($myStats->my_avg_mood >= 4) ? 'success' : 'primary';
            });

        return $stats;
    }

    private function getMyLastMood($userId)
    {
        return Cache::remember("user_{$userId}_mood_trend", now()->addDays(1), function () use ($userId) {
            return SatisfactionMetric::where('user_id', $userId)
                ->latest()
                ->limit(7)
                ->pluck('mood_score')
                ->reverse()
                ->map(fn ($val) => (float) $val)
                ->toArray();
        });
    }

    private function getMyLastEnps($userId)
    {
        return Cache::remember("user_{$userId}_enps_trend", now()->addDays(1), function () use ($userId) {
            return SatisfactionMetric::where('user_id', $userId)
                ->latest()
                ->limit(7)
                ->pluck('enps_score')
                ->reverse()
                ->toArray();
        });
    }

    private function getLastMood()
    {
        return Cache::remember('global_mood_trend', now()->addDays(1), function () {
            $data = SatisfactionMetric::query()
                ->where('created_at', '>=', now()->subDays(30))
                ->select([
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('AVG(mood_score) as avg_score'),
                ])
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('avg_score', 'date');

            return $data;
        });
    }

    private function getLastEnps()
    {
        return Cache::remember('global_enps_trend', now()->addDays(5), function () {
            $stats = SatisfactionMetric::query()
                ->where('created_at', '>=', now()->subDays(30))
                ->select([
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN enps_score >= 9 THEN 1 ELSE 0 END) as promoters'),
                    DB::raw('SUM(CASE WHEN enps_score <= 6 THEN 1 ELSE 0 END) as detractors'),
                ])
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $trend = $stats->mapWithKeys(function ($day) {
                $score = $day->total > 0
                    ? (($day->promoters - $day->detractors) / $day->total) * 100
                    : 0;

                return [$day->date => round($score)];
            });

            return $trend;
        });
    }
}
