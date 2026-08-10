<?php

namespace App\Filament\SuperAdmin\Resources\Schools\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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

                Section::make('Basic Information')
                    ->schema([

                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),



                        TextInput::make('email')
                            ->email()
                            ->required(),

                        TextInput::make('phone')
                            ->tel()
                            ->required(),

                    ])
                    ->columns(2),

                Section::make('Location')
                    ->schema([

                        TextInput::make('address')
                            ->required(),

                        TextInput::make('city'),


                        TextInput::make('district'),

                        TextInput::make('province'),

                        TextInput::make('country')
                            ->default('Nepal'),

                    ])
                    ->columns(2),

                Section::make('School Details')
                    ->schema([

                        TextInput::make('website')
                            ->url(),

                        TextInput::make('principal_name'),

                        DatePicker::make('established_at'),

                        RichEditor::make('description')
                            ->label('Description')
                            ->placeholder('Write about the school...')
                            ->columnSpanFull()
                            ->required(),

                    ])
                    ->columns(2),

                Section::make('Branding')
                    ->schema([

                        FileUpload::make('logo')
                            ->image()
                            ->disk('public')
                            ->directory('school-logos')
                            ->imageEditor()
                            ->maxSize(2048),

                    ]),

                Section::make('Status')
                    ->schema([

                        Toggle::make('status')
                            ->default(true),

                    ]),

            ]);
    }
}
