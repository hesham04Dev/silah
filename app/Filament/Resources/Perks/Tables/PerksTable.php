<?php

namespace App\Filament\Resources\Perks\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PerksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => PerksTable::removeDisabled($query))
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('category')
                    ->searchable(),
                IconColumn::make('is_enabled')
                    ->boolean(),
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('likes_count')
                    ->label('Likes')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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

    public static function removeDisabled($query): Builder
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('is_enabled', true)
                ->orWhere('user_id', $user->id);
        });
    }
}
