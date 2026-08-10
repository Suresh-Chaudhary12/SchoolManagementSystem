<?php

namespace App\Filament\SuperAdmin\Resources\Schools;

use App\Filament\SuperAdmin\Resources\Schools\Pages\CreateSchool;
use App\Filament\SuperAdmin\Resources\Schools\Pages\EditSchool;
use App\Filament\SuperAdmin\Resources\Schools\Pages\ListSchools;
use App\Filament\SuperAdmin\Resources\Schools\Schemas\SchoolForm;
use App\Filament\SuperAdmin\Resources\Schools\Tables\SchoolsTable;
use App\Models\School;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchoolResource extends Resource
{
    protected static ?string $model = School::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'System Management';

    protected static ?int $navigationSort = 1;
    public static function form(Schema $schema): Schema
    {
        return SchoolForm::configure($schema);
    }
    public static function table(Table $table): Table
    {
        return SchoolsTable::configure($table);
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
            'index' => ListSchools::route('/'),
            'create' => CreateSchool::route('/create'),
            'edit' => EditSchool::route('/{record}/edit'),
        ];
    }
}
