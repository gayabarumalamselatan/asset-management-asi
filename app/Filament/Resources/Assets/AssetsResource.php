<?php

namespace App\Filament\Resources\Assets;

use App\Filament\Resources\Assets\Pages\CreateAssets;
use App\Filament\Resources\Assets\Pages\EditAssets;
use App\Filament\Resources\Assets\Pages\ListAssets;
use App\Filament\Resources\Assets\Pages\ViewAssets;
use App\Filament\Resources\Assets\Schemas\AssetsForm;
use App\Filament\Resources\Assets\Schemas\AssetsInfolist;
use App\Filament\Resources\Assets\Tables\AssetsTable;
use App\Models\Assets;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AssetsResource extends Resource
{
    protected static ?string $model = Assets::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Assets';

    public static function form(Schema $schema): Schema
    {
        return AssetsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssets::route('/'),
            'create' => CreateAssets::route('/create'),
            'view' => ViewAssets::route('/{record}'),
            'edit' => EditAssets::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
