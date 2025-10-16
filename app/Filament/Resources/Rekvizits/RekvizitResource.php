<?php

namespace App\Filament\Resources\Rekvizits;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Rekvizits\Pages\CreateRekvizit;
use App\Filament\Resources\Rekvizits\Pages\EditRekvizit;
use App\Filament\Resources\Rekvizits\Pages\ListRekvizits;
use App\Filament\Resources\Rekvizits\Schemas\RekvizitForm;
use App\Filament\Resources\Rekvizits\Tables\RekvizitsTable;
use App\Models\Rekvizit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RekvizitResource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;


    protected static ?string $model = Rekvizit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Rekvizit';

    protected static ?string $modelLabel = 'Реквизиты';

    protected static ?string $pluralModelLabel = 'Реквизиты';

    public static function form(Schema $schema): Schema
    {
        return RekvizitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RekvizitsTable::configure($table);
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
            'index' => ListRekvizits::route('/'),
            'create' => CreateRekvizit::route('/create'),
            'edit' => EditRekvizit::route('/{record}/edit'),
        ];
    }
}
