<?php

namespace App\Filament\Admin\Resources\SubjectTeachers;

use App\Filament\Admin\Resources\SubjectTeachers\Pages\CreateSubjectTeacher;
use App\Filament\Admin\Resources\SubjectTeachers\Pages\EditSubjectTeacher;
use App\Filament\Admin\Resources\SubjectTeachers\Pages\ListSubjectTeachers;
use App\Filament\Admin\Resources\SubjectTeachers\Schemas\SubjectTeacherForm;
use App\Filament\Admin\Resources\SubjectTeachers\Tables\SubjectTeachersTable;
use App\Models\SubjectTeacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SubjectTeacherResource extends Resource
{
    protected static ?string $model = SubjectTeacher::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'subject_id';

    public static function form(Schema $schema): Schema
    {
        return SubjectTeacherForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubjectTeachersTable::configure($table);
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
            'index' => ListSubjectTeachers::route('/'),
            'create' => CreateSubjectTeacher::route('/create'),
            'edit' => EditSubjectTeacher::route('/{record}/edit'),
        ];
    }
}
