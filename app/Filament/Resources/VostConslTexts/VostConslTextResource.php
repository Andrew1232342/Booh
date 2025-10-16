<?php

namespace App\Filament\Resources\VostConslTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\VostConslTexts\Pages\CreateVostConslText;
use App\Filament\Resources\VostConslTexts\Pages\EditVostConslText;
use App\Filament\Resources\VostConslTexts\Pages\ListVostConslTexts;
use App\Filament\Resources\VostConslTexts\Schemas\VostConslTextForm;
use App\Filament\Resources\VostConslTexts\Tables\VostConslTextsTable;
use App\Models\VostConslText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostConslTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Консультация по вопросам налогообложения";

    protected static ?string $model = VostConslText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostConslText';

    protected static ?string $modelLabel = 'Текст под карточки';

    protected static ?string $pluralModelLabel = 'Текст под карточки';

    public static function form(Schema $schema): Schema
    {
        return VostConslTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostConslTextsTable::configure($table);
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
            'index' => ListVostConslTexts::route('/'),
            'create' => CreateVostConslText::route('/create'),
            'edit' => EditVostConslText::route('/{record}/edit'),
        ];
    }
}
