<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                // Password field with logic for Create vs Edit
                TextInput::make('password')
                    ->password()
                    ->label('Password')
                    // Required only when creating a new employee
                    ->required(fn (string $context): bool => $context === 'create')
                    // Don't overwrite existing password if the field is left empty on edit
                    ->dehydrated(fn ($state) => filled($state))
                    // Automatically hash the password before saving to DB
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->helperText('Leave blank to keep current password')
                    ->revealable(), // Adds a "show password" eye icon

                Select::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'employee' => 'Employee',
                    ])
                    ->required()
                    ->default('employee'),

                Select::make('department_id')
                    ->relationship(name: 'department', titleAttribute: 'name')
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required(),
                    ])
                    ->searchable()
                    ->preload(),

                Toggle::make('is_enabled')
                    ->label('Has left the company?')
                    ->helperText('Toggle this if the employee is no longer active.')
                    ->default(false),
            ]);
    }
}
