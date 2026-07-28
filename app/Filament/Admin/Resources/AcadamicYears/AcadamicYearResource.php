<?php

namespace App\Filament\Admin\Resources\AcadamicYears;

use App\Filament\Admin\Resources\AcadamicYears\Pages\CreateAcadamicYear;
use App\Filament\Admin\Resources\AcadamicYears\Pages\EditAcadamicYear;
use App\Filament\Admin\Resources\AcadamicYears\Pages\ListAcadamicYears;
use App\Filament\Admin\Resources\AcadamicYears\Schemas\AcadamicYearForm;
use App\Filament\Admin\Resources\AcadamicYears\Tables\AcadamicYearsTable;
use App\Models\AcadamicYear;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcadamicYearResource extends Resource
{
    protected static ?string $model = AcadamicYear::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcadamicYearForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcadamicYearsTable::configure($table);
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
            'index' => ListAcadamicYears::route('/'),
            'create' => CreateAcadamicYear::route('/create'),
            'edit' => EditAcadamicYear::route('/{record}/edit'),
        ];
    }
}
