<?php

namespace App\Filament\Resources\Zvonoks;

use App\Filament\Resources\Zvonoks\Pages\CreateZvonok;
use App\Filament\Resources\Zvonoks\Pages\EditZvonok;
use App\Filament\Resources\Zvonoks\Pages\ListZvonoks;
use App\Filament\Resources\Zvonoks\Schemas\ZvonokForm;
use App\Filament\Resources\Zvonoks\Tables\ZvonoksTable;
use App\Models\Zvonok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ZvonokResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Заявки на сайте';

    protected static ?string $model = Zvonok::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Zvonok';

    protected static ?string $modelLabel = 'Звонок';

    protected static ?string $pluralModelLabel = 'Звонок';

    public static function form(Schema $schema): Schema
    {
        return ZvonokForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZvonoksTable::configure($table);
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
            'index' => ListZvonoks::route('/'),
            'create' => CreateZvonok::route('/create'),
            'edit' => EditZvonok::route('/{record}/edit'),
        ];
    }
}
