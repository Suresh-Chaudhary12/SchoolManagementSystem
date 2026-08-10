<?php

namespace App\Filament\Admin\Resources\Fees;

use App\Filament\Admin\Resources\Fees\Pages\CreateFee;
use App\Filament\Admin\Resources\Fees\Pages\EditFee;
use App\Filament\Admin\Resources\Fees\Pages\ListFees;
use App\Filament\Admin\Resources\Fees\Schemas\FeeForm;
use App\Filament\Admin\Resources\Fees\Tables\FeesTable;
use App\Models\Fee;
use App\Traits\BelongsToSchool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FeeResource extends Resource
{
    protected static ?string $model = Fee::class;

   protected static string|UnitEnum|null $navigationGroup = '💰 Finance';

    protected static ?string $recordTitleAttribute = 'amount';

    public static function form(Schema $schema): Schema
    {
        return FeeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeesTable::configure($table);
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
            'index' => ListFees::route('/'),
            'create' => CreateFee::route('/create'),
            'edit' => EditFee::route('/{record}/edit'),
        ];
    }

        use BelongsToSchool;
  
}
