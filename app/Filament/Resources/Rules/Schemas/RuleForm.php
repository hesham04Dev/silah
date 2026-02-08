<?php

namespace App\Filament\Resources\Rules\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class RuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(___("title"))
                    ->required(),
                Textarea::make('content')
                ->label(___("content"))
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_enabled')
                ->label(___("enabled"))
                    ->required(),
                Hidden::make('user_id')
            ->default(auth()->id()),
            ]);
    }
}
