<?php

namespace App\Filament\Resources\Perks;

use App\Filament\Resources\Perks\Pages\CreatePerk;
use App\Filament\Resources\Perks\Pages\EditPerk;
use App\Filament\Resources\Perks\Pages\ListPerks;
use App\Filament\Resources\Perks\Schemas\PerkForm;
use App\Filament\Resources\Perks\Tables\PerksTable;
use App\Filament\Resources\RelationManagers\CommentsRelationManager;
use App\Models\Perk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PerkResource extends Resource
{
    protected static ?string $model = Perk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'Perk';

    public static function getModelLabel(): string
    {
        return ___('feature');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('perks');
    }

    public static function form(Schema $schema): Schema
    {
        return PerkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PerksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CommentsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('likes')
            ->orderBy('likes_count', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPerks::route('/'),
            'create' => CreatePerk::route('/create'),
            'edit' => EditPerk::route('/{record}/edit'),
        ];
    }
}
