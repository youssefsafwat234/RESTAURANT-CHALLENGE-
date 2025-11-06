<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('User Information'))
                    ->description(___('Basic user account details'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Full Name'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(___('Enter the user full name')),

                        Forms\Components\TextInput::make('email')
                            ->label(___('Email Address'))
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText(___('User email address for login')),

                        Forms\Components\TextInput::make('password')
                            ->label(___('Password'))
                            ->password()
                            ->required(fn(string $context): bool => $context === 'create')
                            ->confirmed()
                            ->minLength(8)
                            ->dehydrated(fn($state) => filled($state))
                            ->helperText(___('Minimum 8 characters. Leave blank to keep current password when editing.')),
                        TextInput::make('password_confirmation')
                            ->label(___('Confirm Password'))
                            ->password()
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->dehydrated(false)
                            ->same('password')
                            ->helperText(___('Re-enter the password for confirmation.')),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}

