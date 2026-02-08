<?php

namespace App\Filament\Resources\Suggestions\Pages;

use App\Filament\Resources\Suggestions\SuggestionResource;
use App\Models\Suggestion;
use Illuminate\Database\Eloquent\Builder;
use Relaticle\Flowforge\Board;
use Relaticle\Flowforge\BoardResourcePage;
use Relaticle\Flowforge\Column;

class SuggestionBoard extends BoardResourcePage
{
    protected static string $resource = SuggestionResource::class;

    public  function getTitle(): string
    {
        return ___("suggestions_board");
    }

    public function board(Board $board): Board
    {
        return $board
            ->query($this->getEloquentQuery())
            ->recordTitleAttribute('title')
            ->columnIdentifier('status')
            ->positionIdentifier('position') // Enable drag-and-drop with position field
            ->columns([
                Column::make('pending')->label(___('To Do'))->color('gray'),
                Column::make('planned')->label(___('In Progress'))->color('blue'),
                Column::make('done')->label(___('Completed'))->color('green'),
                Column::make('rejected')->label(___('Rejected'))->color('red'),
            ]);
    }

    public function getEloquentQuery(): Builder
    {
        return Suggestion::query();
    }

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()->isAdmin();
    }
}
