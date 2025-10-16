<?php

namespace App\Filament\Resources\VostUtchetTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\VostUtchetTexts\Pages\CreateVostUtchetText;
use App\Filament\Resources\VostUtchetTexts\Pages\EditVostUtchetText;
use App\Filament\Resources\VostUtchetTexts\Pages\ListVostUtchetTexts;
use App\Filament\Resources\VostUtchetTexts\Schemas\VostUtchetTextForm;
use App\Filament\Resources\VostUtchetTexts\Tables\VostUtchetTextsTable;
use App\Models\VostUtchetText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostUtchetTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Восстанавливаем учет";

    protected static ?string $model = VostUtchetText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostUtchetText';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return VostUtchetTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostUtchetTextsTable::configure($table);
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
            'index' => ListVostUtchetTexts::route('/'),
            'create' => CreateVostUtchetText::route('/create'),
            'edit' => EditVostUtchetText::route('/{record}/edit'),
        ];
    }
}
