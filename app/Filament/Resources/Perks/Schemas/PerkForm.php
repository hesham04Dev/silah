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
                    ->label(___("enabled"))
                    ->required()
                    ->columnSpanFull()
                    ->disabled(!auth()->user()->isAdmin())
                    ->default(true),
                TextInput::make('category')
                    ->label(___("category"))
                    ->required(),
                TextInput::make('title')
                    ->label(___("title"))
                    ->required(),
                Textarea::make('content')
                    ->label(___("content"))
                    ->required()
                    ->columnSpanFull(),
                
                Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }
}
