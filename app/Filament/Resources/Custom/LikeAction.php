<?php

namespace App\Filament\Resources\Custom;

use Filament\Actions\Action;

class LikeAction
{
    public static function make()
    {
        return Action::make('like')
            ->label(___('Like'))
            ->icon(fn ($record) => $record->isLikedBy(auth()->user()) ? 'heroicon-s-hand-thumb-up' : 'heroicon-o-hand-thumb-up')
            ->color('success')
            ->action(function ($record) {
                $user = auth()->user();

                if ($record->isLikedBy($user)) {
                    // Unlike: Remove the record
                    $record->likes()->where('user_id', $user->id)->delete();
                } else {
                    // Like: Create the record
                    $record->likes()->create(['user_id' => $user->id]);
                }
            });
    }
}
