<?php

namespace App\Filament\Resources\Branches\Schemas;

use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('Branch Information'))
                    ->description(___('Basic branch details and location information'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Branch Name'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText(___('Enter a unique branch name')),

                        Forms\Components\Textarea::make('address')
                            ->label(___('Address'))
                            ->required()
                            ->maxLength(500)
                            ->rows(3)
                            ->helperText(___('Complete branch address')),

                        Forms\Components\TextInput::make('manager_name')
                            ->label(___('Manager Name'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(___('Branch manager full name')),
                    ])->columns(1),

                Section::make(___('Contact Information'))
                    ->description(___('Branch contact details and communication'))
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label(___('Phone Number'))
                            ->required()
                            ->tel()
                            ->maxLength(20)
                            ->helperText(___('Branch contact phone number')),

                        Forms\Components\TextInput::make('email')
                            ->label(___('Email Address'))
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText(___('Branch contact email address')),
                    ])->columns(2),

                Section::make(___('Operations'))
                    ->description(___('Branch operational settings and schedule'))
                    ->schema([
                        Forms\Components\TimePicker::make('opening_time')
                            ->label(___('Opening Time'))
                            ->required()
                            ->seconds(false)
                            ->helperText(___('Daily opening time')),

                        Forms\Components\TimePicker::make('closing_time')
                            ->label(___('Closing Time'))
                            ->required()
                            ->seconds(false)
                            ->after('opening_time')
                            ->helperText(___('Daily closing time')),

                        Forms\Components\TextInput::make('retention_rate')
                            ->label(___('Retention Rate'))
                            ->required()
                            ->numeric()
                            ->suffix('%')
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(85)
                            ->helperText(___('Customer retention percentage')),

                        Forms\Components\Toggle::make('is_active')
                            ->label(___('Active Status'))
                            ->required()
                            ->default(true)
                            ->helperText(___('Inactive branches will not accept new orders')),
                    ])->columns(2),
            ]);
    }
}
