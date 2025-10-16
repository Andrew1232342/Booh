<?php

namespace App\Filament\Resources\Rukovodstvos;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Rukovodstvos\Pages\CreateRukovodstvo;
use App\Filament\Resources\Rukovodstvos\Pages\EditRukovodstvo;
use App\Filament\Resources\Rukovodstvos\Pages\ListRukovodstvos;
use App\Filament\Resources\Rukovodstvos\Schemas\RukovodstvoForm;
use App\Filament\Resources\Rukovodstvos\Tables\RukovodstvosTable;
use App\Models\Rukovodstvo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RukovodstvoResource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;


    protected static ?string $model = Rukovodstvo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Rukovodstvo';

    protected static ?string $modelLabel = 'Руководство';

    protected static ?string $pluralModelLabel = 'Руководство';

    public static function form(Schema $schema): Schema
    {
        return RukovodstvoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RukovodstvosTable::configure($table);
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
            'index' => ListRukovodstvos::route('/'),
            'create' => CreateRukovodstvo::route('/create'),
            'edit' => EditRukovodstvo::route('/{record}/edit'),
        ];
    }
}
