<?php

namespace App\Filament\Resources\Suggestions\Pages;

use App\Filament\Resources\Suggestions\SuggestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use App\Models\Suggestion;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;

class ListSuggestions extends ListRecords
{
    protected static string $resource = SuggestionResource::class;

    protected function getHeaderActions(): array
    {
        $headers = [];
        if(auth()->user()->isAdmin()){
        $headers[] =   Action::make('kanboard_view')
                ->label(___("kanboard_view")) 
                ->url('./suggestions/board') 
                ->icon('heroicon-o-view-columns');}

        $headers[]=CreateAction::make();
        return $headers;
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(___('all_suggestions')),
            
            'pending' => Tab::make('Pending')
                ->label(___("pending"))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending'))
                ->badge(Suggestion::where('status', 'pending')->count())
                ->badgeColor('warning'),

            'planned' => Tab::make('Planned')
                ->label(___("planned"))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'planned'))
                ->badge(Suggestion::where('status', 'planned')->count())
                ->badgeColor('info'),

            'done' => Tab::make('Implemented')
                ->label(___("implemented"))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'done'))
                ->badge(Suggestion::where('status', 'done')->count())
                ->badgeColor('success'),

            'rejected' => Tab::make('Rejected')
                ->label(___("rejected"))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'rejected'))
                ->badge(Suggestion::where('status', 'rejected')->count())
                ->badgeColor('danger'),
        ];
    }
}
