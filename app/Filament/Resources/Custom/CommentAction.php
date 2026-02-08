<?php

namespace App\Filament\Resources\Custom;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;

class CommentAction
{
    public static function make()
    {
        return Action::make('view_comments')
            ->label(___("comments"))
            ->icon('heroicon-o-chat-bubble-left-right')
            ->modalHeading(___('comments'))
            ->slideOver() // Optional: opens from the side
            ->schema(fn ($record) => [
                RepeatableEntry::make('comments')
                    // ->label(___("comments"))
                    ->hiddenLabel()
                    ->schema([

                        TextEntry::make('user.name')
                            ->hiddenLabel()
                            ->weight('bold')
                            ->color('primary'),

                        TextEntry::make('content')
                            ->hiddenLabel()
                            ->prose(), // Better formatting for long text
                        TextEntry::make('created_at')
                            ->hiddenLabel()
                            ->dateTime()
                            ->alignEnd()
                            ->color('gray')
                            ->size('xs'),
                    ])
                    ->columnSpanFull()
                    ->gap(false)
                    ->grid(1), // Stack them vertically

                Textarea::make('new_comment')
                    ->label(___('Add a comment'))
                    ->placeholder(___('Write something')),
            ])
            ->action(function ($record, array $data) {
                if ($data['new_comment']) {
                    $record->comments()->create([
                        'user_id' => auth()->id(),
                        'content' => $data['new_comment'],
                    ]);
                }
            });
    }
}
