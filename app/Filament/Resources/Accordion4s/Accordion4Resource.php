<?php

namespace App\Filament\Resources\Accordion4s;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Accordion4s\Pages\CreateAccordion4;
use App\Filament\Resources\Accordion4s\Pages\EditAccordion4;
use App\Filament\Resources\Accordion4s\Pages\ListAccordion4s;
use App\Filament\Resources\Accordion4s\Schemas\Accordion4Form;
use App\Filament\Resources\Accordion4s\Tables\Accordion4sTable;
use App\Models\Accordion4;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class Accordion4Resource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;

    protected static string | UnitEnum | null $navigationGroup = 'Вопрос и ответ';

    protected static ?string $model = Accordion4::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'accordion4';

    protected static ?string $modelLabel = 'Налоговая оптимизация';

    protected static ?string $pluralModelLabel = 'Налоговая оптимизация';


    public static function form(Schema $schema): Schema
    {
        return Accordion4Form::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Accordion4sTable::configure($table);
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
            'index' => ListAccordion4s::route('/'),
            'create' => CreateAccordion4::route('/create'),
            'edit' => EditAccordion4::route('/{record}/edit'),
        ];
    }
}
