<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use App\Models\Report;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        $headers = [];
        if(auth()->user()->isAdmin()){
        $headers[] =Action::make('view_docs')
                ->label("Kanboard View") 
                ->url('./reports/board') 
                ->icon('heroicon-o-view-columns');}

        $headers[]=CreateAction::make();
        return $headers;
       
    }

     public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Suggestions'),
            
            'open' => Tab::make('Open')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'open'))
                ->badge(Report::where('status', 'open')->count())
                ->badgeColor('warning'),

            'investigating' => Tab::make('Investigating')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'investigating'))
                ->badge(Report::where('status', 'investigating')->count())
                ->badgeColor('info'),

            'resolved' => Tab::make('Resolved')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'resolved'))
                ->badge(Report::where('status', 'resolved')->count())
                ->badgeColor('success'),

            
        ];
    }
}
