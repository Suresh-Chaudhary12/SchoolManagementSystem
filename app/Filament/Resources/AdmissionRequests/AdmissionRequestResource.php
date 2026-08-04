<?php

namespace App\Filament\Resources\AdmissionRequests;

use App\Filament\Resources\AdmissionRequests\Pages\CreateAdmissionRequest;
use App\Filament\Resources\AdmissionRequests\Pages\EditAdmissionRequest;
use App\Filament\Resources\AdmissionRequests\Pages\ListAdmissionRequests;
use App\Filament\Resources\AdmissionRequests\Schemas\AdmissionRequestForm;
use App\Filament\Resources\AdmissionRequests\Tables\AdmissionRequestsTable;
use App\Models\AdmissionRequest;
use App\Traits\BelongsToSchool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdmissionRequestResource extends Resource
{
    protected static ?string $model = AdmissionRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     protected static string|UnitEnum|null $navigationGroup = '📚 Academic';

       protected static ?int $navigationSort = 6;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AdmissionRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdmissionRequestsTable::configure($table);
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
            'index' => ListAdmissionRequests::route('/'),
            'create' => CreateAdmissionRequest::route('/create'),
            'edit' => EditAdmissionRequest::route('/{record}/edit'),
        ];
    }

        use BelongsToSchool;

}
