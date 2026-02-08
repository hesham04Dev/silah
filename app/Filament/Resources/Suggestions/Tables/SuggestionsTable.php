<?php

namespace App\Filament\Resources\Suggestions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\Custom\CommentAction;
use App\Filament\Resources\Custom\LikeAction;

use Filament\Tables\Table;

class SuggestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                ->label(___("title"))
            ->searchable()
            ->sortable(),
        TextColumn::make('user.name')
            ->label(___("Suggested By"))
            ->sortable(),
            TextColumn::make('status')
            ->label(___("status"))
            ->formatStateUsing(fn (string $state): string => __($state))
            ->colors([
                'warning' => 'pending',
                'primary' => 'planned',
                'success' => 'done',
                'danger' => 'rejected',
            ]),
            TextColumn::make('likes_count')
                ->label(___("likes"))
                
                ->badge()
                ->color('success')
                ->sortable(), 
            ])
            ->filters([
                //
            ])
            ->recordActions([
                LikeAction::make(),
                CommentAction::make(),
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
