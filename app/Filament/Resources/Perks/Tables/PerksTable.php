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

use App\Filament\Resources\Custom\CommentAction;
use App\Filament\Resources\Custom\LikeAction;
class PerksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => PerksTable::removeDisabled($query))
            ->columns([
                TextColumn::make('title')
                    ->label(___("title"))
                    ->searchable(),
                TextColumn::make('category')
                    ->label(___("category"))
                    ->searchable(),
                IconColumn::make('is_enabled')
                    ->label(___("category"))
                    ->boolean(),
                TextColumn::make('user.name')
                    ->label(___("employee"))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('likes_count')
                    ->label(___('likes'))
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(___("created_at"))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(___("updated_at"))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                CommentAction::make(),
                LikeAction::make(),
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
