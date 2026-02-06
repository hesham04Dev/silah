<?php

namespace App\Filament\Resources\Perks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;

class PerkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('is_enabled')
                    ->required()
                    ->disabled(!auth()->user()->isAdmin())
                    ->default(true),
                TextInput::make('title')
                    ->required(),
                Textarea::make('content')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('category')
                    ->required(),
                Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }
}
