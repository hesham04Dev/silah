<?php

namespace App\Filament\Resources\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    public static function getTitle(?Model $ownerRecord, string $pageClass): string
    {
        return ___('comments');
    }

    public static function getModelLabel(): string
    {
        return ___('comment');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('comments');
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Textarea::make('content')
                    ->label(___('content'))
                    ->required()
                    ->columnSpanFull(),
                // user_id is set automatically via the relationship
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute(___('content'))
            ->columns([
                TextColumn::make('user.name')->label(___('employee')),
                TextColumn::make('content')->label(___('content'))->limit(50),
                TextColumn::make('created_at')->label(___('created_at'))->dateTime(),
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
