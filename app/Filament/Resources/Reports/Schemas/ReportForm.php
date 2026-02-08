<?php

namespace App\Filament\Resources\Reports\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;

class ReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
    ->components([
        Select::make('category')
            ->label(___("category"))
            ->options([
                'safety' => ___('Safety & Health'),
                'harassment' => ___('Harassment/Bullying'),
                'tech' => ___('Technical/Tools'),
                'culture' => ___('Company Culture'),
                'other' => ___('Other'),
            ])
            ->required(),
        Select::make('status')
            ->label(___("status"))
            ->options([
                'open' => ___('Open'),
                'investigating' => ___('Investigating'),
                'resolved' => ___('Resolved'),
            ])
            ->default('open')
            ->hidden(fn () => auth()->user()->isAdmin()) 
            ->required(),
        Textarea::make('content')
            ->label(___('Describe the issue'))
            ->required()
            ->columnSpanFull(),

        

        // Auto-set the user_id to the logged-in user
        Hidden::make('user_id')
            ->default(auth()->id()),

        // Employees don't change status, Admins do. 
        // We show it only if the user is an admin.
        
    ]);
    }
}
