<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use Relaticle\Flowforge\Board;
use Relaticle\Flowforge\BoardResourcePage;
use Relaticle\Flowforge\Column;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;



class ReportBoard extends BoardResourcePage
{
    protected static string $resource = ReportResource::class;
    
    public function board(Board $board): Board
    {
        return $board
         ->cardSchema(fn (Schema $schema) => $schema->components([
            TextEntry::make('content')->limit("100"),
        ]))
            ->query($this->getEloquentQuery())
            ->recordTitleAttribute('category')
            ->columnIdentifier('status')
            ->positionIdentifier('position') 
            ->columns([
                Column::make('open')->label('Open')->color('gray'),
                Column::make('investigating')->label('In Progress')->color('blue'),
                Column::make('resolved')->label('Completed')->color('green'),
            ]);
    }

    public function getEloquentQuery(): Builder
    {
        return Report::query();
    }

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()->isAdmin();
    }


}