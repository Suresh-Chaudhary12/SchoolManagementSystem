<?php

namespace App\Filament\Admin\Resources\Results;

use App\Filament\Admin\Resources\Results\Pages\CreateResults;
use App\Filament\Admin\Resources\Results\Pages\EditResults;
use App\Filament\Admin\Resources\Results\Pages\ListResults;
use App\Filament\Admin\Resources\Results\Schemas\ResultsForm;
use App\Filament\Admin\Resources\Results\Tables\ResultsTable;
use App\Models\Results;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ResultsResource extends Resource
{
    protected static ?string $model = Results::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'grade';

    public static function form(Schema $schema): Schema
    {
        return ResultsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResultsTable::configure($table);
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
            'index' => ListResults::route('/'),
            'create' => CreateResults::route('/create'),
            'edit' => EditResults::route('/{record}/edit'),
        ];
    }
}
