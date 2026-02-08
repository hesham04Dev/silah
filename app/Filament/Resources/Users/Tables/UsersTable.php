<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(___("name"))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(___("email"))
                    ->searchable(),
                TextColumn::make('role')
                    ->label(___("role"))
                    ->formatStateUsing(fn (string $state): string => __($state))
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label(___("department"))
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
                IconColumn::make('is_enabled')
                    ->label(___("enabled"))
                    ->boolean(),
                
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
