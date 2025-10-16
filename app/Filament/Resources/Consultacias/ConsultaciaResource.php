<?php

namespace App\Filament\Resources\Consultacias;

use App\Filament\Resources\Consultacias\Pages\CreateConsultacia;
use App\Filament\Resources\Consultacias\Pages\EditConsultacia;
use App\Filament\Resources\Consultacias\Pages\ListConsultacias;
use App\Filament\Resources\Consultacias\Schemas\ConsultaciaForm;
use App\Filament\Resources\Consultacias\Tables\ConsultaciasTable;
use App\Models\Consultacia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ConsultaciaResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Заявки на сайте';

    protected static ?string $model = Consultacia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Consultacia';

    protected static ?string $modelLabel = 'Консультация';

    protected static ?string $pluralModelLabel = 'Консультация';


    public static function form(Schema $schema): Schema
    {
        return ConsultaciaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConsultaciasTable::configure($table);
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
            'index' => ListConsultacias::route('/'),
            'create' => CreateConsultacia::route('/create'),
            'edit' => EditConsultacia::route('/{record}/edit'),
        ];
    }
}
