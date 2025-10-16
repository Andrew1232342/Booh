<?php

namespace App\Filament\Resources\PomogaemTexts;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\PomogaemTexts\Pages\CreatePomogaemText;
use App\Filament\Resources\PomogaemTexts\Pages\EditPomogaemText;
use App\Filament\Resources\PomogaemTexts\Pages\ListPomogaemTexts;
use App\Filament\Resources\PomogaemTexts\Schemas\PomogaemTextForm;
use App\Filament\Resources\PomogaemTexts\Tables\PomogaemTextsTable;
use App\Models\PomogaemText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogaemTextResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Помогаем";

    protected static ?string $model = PomogaemText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogaemText';

    protected static ?string $modelLabel = 'Текст карточек';

    protected static ?string $pluralModelLabel = 'Текст карточек';

    public static function form(Schema $schema): Schema
    {
        return PomogaemTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogaemTextsTable::configure($table);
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
            'index' => ListPomogaemTexts::route('/'),
            'create' => CreatePomogaemText::route('/create'),
            'edit' => EditPomogaemText::route('/{record}/edit'),
        ];
    }
}
