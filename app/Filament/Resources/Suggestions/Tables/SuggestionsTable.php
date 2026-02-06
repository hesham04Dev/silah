<?php

namespace App\Filament\Resources\Suggestions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Table;

class SuggestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
            ->searchable()
            ->sortable(),
        TextColumn::make('user.name')
            ->label('Suggested By')
            ->sortable(),
            TextColumn::make('status')
            ->colors([
                'warning' => 'pending',
                'primary' => 'planned',
                'success' => 'done',
                'danger' => 'rejected',
            ]),
            TextColumn::make('likes_count')
                ->label('Likes')
                ->badge()
                ->color('success')
                ->sortable(), 
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('like')
                ->label(fn ($record) => $record->isLikedBy(auth()->user()) ? 'Unlike' : 'Like')
                ->icon(fn ($record) => $record->isLikedBy(auth()->user()) ? 'heroicon-s-hand-thumb-up' : 'heroicon-o-hand-thumb-up')
                ->color(fn ($record) => $record->isLikedBy(auth()->user()) ? 'danger' : 'success')
                ->action(function ($record) {
                    $user = auth()->user();
                    
                    if ($record->isLikedBy($user)) {
                        // Unlike: Remove the record
                        $record->likes()->where('user_id', $user->id)->delete();
                    } else {
                        // Like: Create the record
                        $record->likes()->create(['user_id' => $user->id]);
                    }
                }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
