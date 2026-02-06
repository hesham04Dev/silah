<?php

namespace App\Filament\Resources\Reports\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;

class ReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')
                    ->searchable(),
                
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->numeric()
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
                Action::make('view_comments')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->modalHeading('Comments')
                    ->slideOver() // Optional: opens from the side
                    ->schema(fn ($record) => [
                        RepeatableEntry::make('comments')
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
                ->label('Add a comment')
                ->placeholder('Write something...')
                    ])
                    ->action(function ($record, array $data) {
                        if ($data['new_comment']) {
                            $record->comments()->create([
                                'user_id' => auth()->id(),
                                'content' => $data['new_comment'],
                            ]);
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
