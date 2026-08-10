<?php

namespace App\Filament\Admin\Resources\Notices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Notice Information')
                    ->description('Create a notice for students, teachers, or staff.')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                TextInput::make('title')
                                    ->label('Notice Title')
                                    ->placeholder('Enter notice title')
                                    ->required()
                                    ->maxLength(255),

                                DatePicker::make('posted_date')
                                    ->label('Posted Date')
                                    ->default(now())
                                    ->required(),



                                TextInput::make('posted_by_name')
                                    ->label('Posted By')
                                    ->disabled()
                                    ->default(fn () => Auth::user()->name)
                                    ->required()
                                    ->dehydrated(false),
                            ]),

                        Textarea::make('description')
                            ->label('Notice Description')
                            ->placeholder('Write the notice here...')
                            ->rows(6)
                            ->columnSpanFull()
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
