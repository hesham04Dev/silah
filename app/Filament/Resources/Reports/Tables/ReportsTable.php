<?php

namespace App\Filament\Resources\Reports\Tables;


use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Resources\Custom\CommentAction;



class ReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')
                    ->label(___("category"))
                    ->searchable(),
                
                TextColumn::make('status')
                    ->label(___("status"))
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => __($state)),
                TextColumn::make('user.name')
                    ->label(___("employee"))
                    ->numeric()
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
