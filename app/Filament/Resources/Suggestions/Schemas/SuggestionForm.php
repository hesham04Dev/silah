<?php

namespace App\Filament\Resources\Suggestions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;

class SuggestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
    ->components([
        TextInput::make('title')
            ->label(___('title'))
            ->placeholder('e.g., Free fruit in the breakroom')
            ->required()
            ->maxLength(255),

        Select::make('status')
            ->label(___('status'))
            ->options([
                'pending' => ___('Pending Review'),
                'planned' => ___('Planned'),
                'done' => ___('Implemented'),
                'rejected' => ___('Rejected'),
            ])
            ->default('pending')
            ->required()
            // Only admins can change the status
            ->disabled(fn () => !(auth()->user()->isAdmin()))
            ->dehydrated(), 
        Textarea::make('content')
            ->label(___('Describe your suggestion'))
            ->required()
            ->columnSpanFull(),

        // Automate the user_id
        Hidden::make('user_id')
            ->default(auth()->id()),

    ]);
    }
}
