<?php

namespace App\Filament\Admin\Resources\Exams;

use App\Filament\Admin\Resources\Exams\Pages\CreateExam;
use App\Filament\Admin\Resources\Exams\Pages\EditExam;
use App\Filament\Admin\Resources\Exams\Pages\ListExams;
use App\Filament\Admin\Resources\Exams\Schemas\ExamForm;
use App\Filament\Admin\Resources\Exams\Tables\ExamsTable;
use App\Models\Exam;
use App\Traits\BelongsToSchool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;

   protected static string|UnitEnum|null $navigationGroup = '📝 Examination';

protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'section_id';

    public static function form(Schema $schema): Schema
    {
        return ExamForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExamsTable::configure($table);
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
            'index' => ListExams::route('/'),
            'create' => CreateExam::route('/create'),
            'edit' => EditExam::route('/{record}/edit'),
        ];
    }

        use BelongsToSchool;
  
}
