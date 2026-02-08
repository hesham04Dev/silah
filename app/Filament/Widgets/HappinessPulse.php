<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Filament\Notifications\Notification;
use App\Models\SatisfactionMetric;

class HappinessPulse extends Widget
{
    protected static ?int $sort = 3;
    protected  string $view = 'filament.widgets.happiness-pulse';
    
    // This allows the widget to span the full width
    protected int | string | array $columnSpan = 'full';

    public function getDynamicMessage(): string
    {
        $messages = ___("motivational_messages");
        
        return $messages[array_rand($messages)];
    }

     public function submitMood(int $score)
    {
        $metric = SatisfactionMetric::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->firstOrNew();

        $metric->user_id = auth()->id();
        $metric->mood_score = $score;
        $metric->save();
        
        $this->sendThanks();
    }

    public function submitEnps(int $score)
    {
        $metric = SatisfactionMetric::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->firstOrNew();

        $metric->user_id = auth()->id();
        $metric->enps_score = $score;
        $metric->save();
        $this->sendThanks();
    }

    protected function sendThanks()
    {
        Notification::make()
            ->title(___('Feedback Received'))
            ->body(___('thank_helping_make_better_place_work'))
            ->success()
            ->send();
    }
}

