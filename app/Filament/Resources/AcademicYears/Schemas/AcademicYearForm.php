<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
    ->components([
        Section::make('Academic Year Information')
            ->icon('heroicon-o-calendar-days')
            ->description('Configure the academic session.')
            ->schema([

                Grid::make(2)
                    ->schema([

                        TextInput::make('name')
                            ->label('Academic Year')
                            ->placeholder('2026/2027')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),


                        Toggle::make('is_active')
                            ->label('Current Academic Year')
                            ->default(false)
                            ->inline(false),

                        DatePicker::make('start_date')
                            ->required()
                            ->native(false)
                            ->live(),

                        DatePicker::make('end_date')
                            ->required()
                            ->native(false)
                            ->after('start_date'),

                    ]),

            ])->columnSpanFull(),


    ]);
    }
}
