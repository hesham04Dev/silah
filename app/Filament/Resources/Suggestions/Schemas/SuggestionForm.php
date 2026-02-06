<?php

namespace App\Filament\Resources\Suggestions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;

use Filament\Infolists\Infolist;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
class SuggestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
    ->components([
        TextInput::make('title')
            ->label('Idea Title')
            ->placeholder('e.g., Free fruit in the breakroom')
            ->required()
            ->maxLength(255),

        Select::make('status')
            ->options([
                'pending' => 'Pending Review',
                'planned' => 'Planned',
                'done' => 'Implemented',
                'rejected' => 'Rejected',
            ])
            ->default('pending')
            ->required()
            // Only admins can change the status
            ->disabled(fn () => !(auth()->user()->isAdmin()))
            ->dehydrated(), 
        Textarea::make('content')
            ->label('Describe your suggestion')
            ->required()
            ->columnSpanFull(),

        // Automate the user_id
        Hidden::make('user_id')
            ->default(auth()->id()),

        // Show status as a read-only badge for employees, 
        // but a Select for Admins.
        



            RepeatableEntry::make('comments')
                ->columnSpanFull()
                ->gap(false)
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
    ]);
    }
}
