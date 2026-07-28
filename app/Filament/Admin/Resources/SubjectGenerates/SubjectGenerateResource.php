<?php

namespace App\Filament\Admin\Resources\SubjectGenerates;

use App\Filament\Admin\Resources\SubjectGenerates\Pages\CreateSubjectGenerate;
use App\Filament\Admin\Resources\SubjectGenerates\Pages\EditSubjectGenerate;
use App\Filament\Admin\Resources\SubjectGenerates\Pages\ListSubjectGenerates;
use App\Filament\Admin\Resources\SubjectGenerates\Schemas\SubjectGenerateForm;
use App\Filament\Admin\Resources\SubjectGenerates\Tables\SubjectGeneratesTable;
use App\Models\SubjectGenerate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SubjectGenerateResource extends Resource
{
    protected static ?string $model = SubjectGenerate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return SubjectGenerateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubjectGeneratesTable::configure($table);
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
            'index' => ListSubjectGenerates::route('/'),
            'create' => CreateSubjectGenerate::route('/create'),
            'edit' => EditSubjectGenerate::route('/{record}/edit'),
        ];
    }
}
