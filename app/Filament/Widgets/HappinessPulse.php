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
        $messages = [
            "If you have anything that reduces your comfort at work, please tell us.",
            "Your comfort at work is our responsibility.",
            "How are you feeling today? Your feedback helps us grow.",
        ];
        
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
            ->title('Feedback Received')
            ->body('Thank you for helping us make this a better place to work.')
            ->success()
            ->send();
    }
}

