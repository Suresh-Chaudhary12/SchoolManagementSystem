<?php

namespace App\Filament\Admin\Resources\ClassSubjectGenerates;

use App\Filament\Admin\Resources\ClassSubjectGenerates\Pages\CreateClassSubjectGenerate;
use App\Filament\Admin\Resources\ClassSubjectGenerates\Pages\EditClassSubjectGenerate;
use App\Filament\Admin\Resources\ClassSubjectGenerates\Pages\ListClassSubjectGenerates;
use App\Filament\Admin\Resources\ClassSubjectGenerates\Schemas\ClassSubjectGenerateForm;
use App\Filament\Admin\Resources\ClassSubjectGenerates\Tables\ClassSubjectGeneratesTable;
use App\Models\ClassSubjectGenerate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClassSubjectGenerateResource extends Resource
{
    protected static ?string $model = ClassSubjectGenerate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'subject_id';

    public static function form(Schema $schema): Schema
    {
        return ClassSubjectGenerateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassSubjectGeneratesTable::configure($table);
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
            'index' => ListClassSubjectGenerates::route('/'),
            'create' => CreateClassSubjectGenerate::route('/create'),
            'edit' => EditClassSubjectGenerate::route('/{record}/edit'),
        ];
    }
}
