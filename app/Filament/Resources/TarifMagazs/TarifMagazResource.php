<?php

namespace App\Filament\Resources\TarifMagazs;

use App\Filament\Clusters\Tarif\TarifCluster;
use App\Filament\Resources\TarifMagazs\Pages\CreateTarifMagaz;
use App\Filament\Resources\TarifMagazs\Pages\EditTarifMagaz;
use App\Filament\Resources\TarifMagazs\Pages\ListTarifMagazs;
use App\Filament\Resources\TarifMagazs\Schemas\TarifMagazForm;
use App\Filament\Resources\TarifMagazs\Tables\TarifMagazsTable;
use App\Models\TarifMagaz;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TarifMagazResource extends Resource
{
    protected static ?string $cluster = TarifCluster::class;

    protected static ?string $model = TarifMagaz::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'TarifMagaz';

    protected static ?string $modelLabel = 'Магазин товаров';

    protected static ?string $pluralModelLabel = 'Магазин товаров';

    public static function form(Schema $schema): Schema
    {
        return TarifMagazForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TarifMagazsTable::configure($table);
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
            'index' => ListTarifMagazs::route('/'),
            'create' => CreateTarifMagaz::route('/create'),
            'edit' => EditTarifMagaz::route('/{record}/edit'),
        ];
    }
}
