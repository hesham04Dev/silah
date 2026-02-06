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
            ->options([
                'safety' => 'Safety & Health',
                'harassment' => 'Harassment/Bullying',
                'tech' => 'Technical/Tools',
                'culture' => 'Company Culture',
                'other' => 'Other',
            ])
            ->required(),

        Textarea::make('content')
            ->label('Describe the issue')
            ->required()
            ->columnSpanFull(),

        

        // Auto-set the user_id to the logged-in user
        Hidden::make('user_id')
            ->default(auth()->id()),

        // Employees don't change status, Admins do. 
        // We show it only if the user is an admin.
        Select::make('status')
            ->options([
                'open' => 'Open',
                'investigating' => 'Investigating',
                'resolved' => 'Resolved',
            ])
            ->default('open')
            ->hidden(fn () => auth()->user()->isAdmin()) 
            ->required(),
    ]);
    }
}
