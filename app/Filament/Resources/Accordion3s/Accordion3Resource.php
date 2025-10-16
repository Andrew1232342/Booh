<?php

namespace App\Filament\Resources\Accordion3s;

use App\Filament\Clusters\Company\CompanyCluster;
use App\Filament\Resources\Accordion3s\Pages\CreateAccordion3;
use App\Filament\Resources\Accordion3s\Pages\EditAccordion3;
use App\Filament\Resources\Accordion3s\Pages\ListAccordion3s;
use App\Filament\Resources\Accordion3s\Schemas\Accordion3Form;
use App\Filament\Resources\Accordion3s\Tables\Accordion3sTable;
use App\Models\Accordion3;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class Accordion3Resource extends Resource
{
    protected static ?string $cluster = CompanyCluster::class;

    protected static string | UnitEnum | null $navigationGroup = 'Вопрос и ответ';

    protected static ?string $model = Accordion3::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'accordion3';

    protected static ?string $modelLabel = 'Ценообразование';

    protected static ?string $pluralModelLabel = 'Ценообразование';


    public static function form(Schema $schema): Schema
    {
        return Accordion3Form::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Accordion3sTable::configure($table);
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
            'index' => ListAccordion3s::route('/'),
            'create' => CreateAccordion3::route('/create'),
            'edit' => EditAccordion3::route('/{record}/edit'),
        ];
    }
}
