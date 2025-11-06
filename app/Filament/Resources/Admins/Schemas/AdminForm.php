<?php

namespace App\Filament\Resources\Admins\Schemas;

use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('Admin Information'))
                    ->description(___('Basic admin account details'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Full Name'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(___('Enter the admin full name')),

                        Forms\Components\TextInput::make('email')
                            ->label(___('Email Address'))
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText(___('Admin email address for login')),

                        Forms\Components\TextInput::make('password')
                            ->label(___('Password'))
                            ->password()
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->dehydrated(fn($state) => filled($state))
                            ->helperText(___('Minimum 8 characters. Leave blank to keep current password when editing.')),

                        Forms\Components\Toggle::make('is_active')
                            ->label(___('Active Status'))
                            ->required()
                            ->default(true)
                            ->helperText(___('Inactive admins cannot access the admin panel')),
                    ])->columnSpanFull(),
            ]);
    }
}

