<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('School Information')
                    ->description('Basic information about the school')
                    ->schema([

                        TextInput::make('name')
                            ->label('School Name')
                            ->placeholder('Enter school name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('School Email')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->placeholder('example@school.com'),

                        TextInput::make('phone')
                            ->label('Contact Number')
                            ->tel()
                            ->placeholder('98XXXXXXXX'),

                        TextInput::make('address')
                            ->label('School Address')
                            ->placeholder('Enter school address'),

                    ])
                    ->columns(2),


                Section::make('School Branding')
                    ->description('Upload school logo')
                    ->schema([

                        FileUpload::make('logo')
                            ->label('School Logo')
                            ->image()
                            ->directory('schools/logos')
                            ->imageEditor()
                            ->maxSize(2048),

                    ]),


                Section::make('Additional Details')
                    ->schema([

                        Textarea::make('description')
                            ->label('About School')
                            ->placeholder('Write school description...')
                            ->rows(4)
                            ->columnSpanFull(),

                        Toggle::make('status')
                            ->label('Active School')
                            ->default(true),

                    ]),


            ]);
    }
}
