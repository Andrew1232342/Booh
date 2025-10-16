<?php

namespace App\Filament\Resources\Accordion1s;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Accordion1s\Pages\CreateAccordion1;
use App\Filament\Resources\Accordion1s\Pages\EditAccordion1;
use App\Filament\Resources\Accordion1s\Pages\ListAccordion1s;
use App\Filament\Resources\Accordion1s\Schemas\Accordion1Form;
use App\Filament\Resources\Accordion1s\Tables\Accordion1sTable;
use App\Models\Accordion1;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class Accordion1Resource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;

    protected static ?string $model = Accordion1::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'accordion1';

    protected static string | UnitEnum | null $navigationGroup = 'Вопрос и ответ';

    protected static ?string $modelLabel = 'Общие вопросы';

    protected static ?string $pluralModelLabel = 'Общие вопросы';


    public static function form(Schema $schema): Schema
    {
        return Accordion1Form::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Accordion1sTable::configure($table);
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
            'index' => ListAccordion1s::route('/'),
            'create' => CreateAccordion1::route('/create'),
            'edit' => EditAccordion1::route('/{record}/edit'),
        ];
    }
}
