<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                DatePicker::make('dob'),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                Select::make('role')
                    ->options(['user' => 'User', 'counselor' => 'Counselor', 'admin' => 'Admin'])
                    ->default('user')
                    ->required(),
                TextInput::make('language')
                    ->required()
                    ->default('en'),
                DateTimePicker::make('last_seen_at'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
