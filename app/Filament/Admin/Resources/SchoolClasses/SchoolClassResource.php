<?php

namespace App\Filament\Admin\Resources\SchoolClasses;

use App\Filament\Admin\Resources\SchoolClasses\Pages\CreateSchoolClass;
use App\Filament\Admin\Resources\SchoolClasses\Pages\EditSchoolClass;
use App\Filament\Admin\Resources\SchoolClasses\Pages\ListSchoolClasses;
use App\Filament\Admin\Resources\SchoolClasses\Schemas\SchoolClassForm;
use App\Filament\Admin\Resources\SchoolClasses\Tables\SchoolClassesTable;
use App\Models\SchoolClass;
use App\Traits\BelongsToSchool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchoolClassResource extends Resource
{
    protected static ?string $model = SchoolClass::class;


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;
    protected static string|UnitEnum|null $navigationGroup = '📚 Academic';

       protected static ?int $navigationSort = 2;


    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SchoolClassForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolClassesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchoolClasses::route('/'),
            'create' => CreateSchoolClass::route('/create'),
            'edit' => EditSchoolClass::route('/{record}/edit'),
        ];
    }
    use BelongsToSchool;

}
