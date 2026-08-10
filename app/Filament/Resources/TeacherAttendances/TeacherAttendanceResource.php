<?php

namespace App\Filament\Resources\TeacherAttendances;

use App\Filament\Resources\TeacherAttendances\Pages\CreateTeacherAttendance;
use App\Filament\Resources\TeacherAttendances\Pages\EditTeacherAttendance;
use App\Filament\Resources\TeacherAttendances\Pages\ListTeacherAttendances;
use App\Filament\Resources\TeacherAttendances\Schemas\TeacherAttendanceForm;
use App\Filament\Resources\TeacherAttendances\Tables\TeacherAttendancesTable;
use App\Models\TeacherAttendance;
use App\Traits\BelongsToSchool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TeacherAttendanceResource extends Resource
{
    protected static ?string $model = TeacherAttendance::class;

  protected static string|UnitEnum|null $navigationGroup = '📚 Attendance' ;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return TeacherAttendanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherAttendancesTable::configure($table);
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
            'index' => ListTeacherAttendances::route('/'),
            'create' => CreateTeacherAttendance::route('/create'),
            'edit' => EditTeacherAttendance::route('/{record}/edit'),
        ];
    }

        use BelongsToSchool;
    
}
