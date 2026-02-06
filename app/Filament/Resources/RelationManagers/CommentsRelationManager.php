<?php

namespace App\Filament\Resources\RelationManagers;


use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables;


class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    public function form(Schema $form): Schema
{
    return $form
        ->schema([
            Textarea::make('content')
                ->required()
                ->columnSpanFull(),
            // user_id is set automatically via the relationship
        ]);
}

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('content')
        ->columns([
            TextColumn::make('user.name')->label('User'),
            TextColumn::make('content')->limit(50),
            TextColumn::make('created_at')->dateTime(),
        ])
        ->headerActions([
            CreateAction::make()
                ->mutateDataUsing(function (array $data): array {
                    $data['user_id'] = auth()->id();
                    return $data;
                }),
        ]);
    }
}
