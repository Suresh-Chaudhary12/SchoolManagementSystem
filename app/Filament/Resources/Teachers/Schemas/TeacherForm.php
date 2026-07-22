<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->statePath('user')
                    ->components([
                        TextInput::make('name')
                            ->required(),

                        TextInput::make('email')
                            ->email()
                            ->required(),

                        TextInput::make('password')
                            ->password()
                            ->required(),

                        FileUpload::make('profile_photo')
                            ->label('Profile Photo')
                            ->image(),
                    ]),

                    Section::make('Teacher Personal Details')

                    ->components([

                TextInput::make('phone')
                    ->tel(),

                TextInput::make('qualification'),

                DatePicker::make('joining_date')
                    ->required(),

                TextInput::make('address')
                    ->required(),

                TextInput::make('salary')
                    ->numeric(),

                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->default('active')
                    ->required(),
                    ]),
            ]);
    }
}
