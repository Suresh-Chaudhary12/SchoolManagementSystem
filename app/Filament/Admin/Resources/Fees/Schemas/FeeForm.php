<?php

namespace App\Filament\Admin\Resources\Fees\Schemas;


use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fee Information')
                    ->description('Enter the student fee details.')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                Select::make('student_id')
                                    ->label('Student')
                                    ->relationship('student', 'admission_no')
                                    ->getOptionLabelFromRecordUsing(
                                        fn($record) =>
                                        $record->admission_no . ' - ' . $record->user->name
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Select::make('fee_type')
                                    ->label('Fee Type')
                                    ->options([
                                        'Admission Fee' => 'Admission Fee',
                                        'Monthly Fee' => 'Monthly Fee',
                                        'Exam Fee' => 'Exam Fee',
                                        'Library Fee' => 'Library Fee',
                                        'Transport Fee' => 'Transport Fee',
                                        'Hostel Fee' => 'Hostel Fee',
                                        'Other' => 'Other',
                                    ])
                                    ->searchable()
                                    ->required(),

                                TextInput::make('amount')
                                    ->label('Amount')
                                    ->numeric()
                                    ->prefix('Rs.')
                                    ->required(),

                                DatePicker::make('due_date')
                                    ->label('Due Date')
                                    ->native(false)
                                    ->required(),

                                Select::make('paid_status')
                                    ->label('Payment Status')
                                    ->options([
                                        'unpaid' => '❌ Unpaid',
                                        'partial' => '🟡 Partial',
                                        'paid' => '✅ Paid',
                                    ])
                                    ->default('unpaid')
                                    ->native(false)
                                    ->required(),

                                Select::make('payment_type')
                                    ->label('Payment Method')
                                    ->options([
                                        'cash' => '💵 Cash',
                                        'khalti' => '🟣 Khalti',
                                        'bank' => '🏦 Bank Transfer',
                                    ])
                                    ->default('cash')
                                    ->native(false)
                                    ->required(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
