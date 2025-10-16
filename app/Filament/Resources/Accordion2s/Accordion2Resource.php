<?php

namespace App\Filament\Resources\Accordion2s;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Accordion2s\Pages\CreateAccordion2;
use App\Filament\Resources\Accordion2s\Pages\EditAccordion2;
use App\Filament\Resources\Accordion2s\Pages\ListAccordion2s;
use App\Filament\Resources\Accordion2s\Schemas\Accordion2Form;
use App\Filament\Resources\Accordion2s\Tables\Accordion2sTable;
use App\Models\Accordion2;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class Accordion2Resource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;

    protected static string | UnitEnum | null $navigationGroup = 'Вопрос и ответ';

    protected static ?string $model = Accordion2::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'accordion2';

    protected static ?string $modelLabel = 'Вопросы по услугам';

    protected static ?string $pluralModelLabel = 'Вопросы по услугам';


    public static function form(Schema $schema): Schema
    {
        return Accordion2Form::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Accordion2sTable::configure($table);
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
            'index' => ListAccordion2s::route('/'),
            'create' => CreateAccordion2::route('/create'),
            'edit' => EditAccordion2::route('/{record}/edit'),
        ];
    }
}
