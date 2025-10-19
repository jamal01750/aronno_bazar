<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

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
                    ->email()
                    ->required()
                    ->unique(User::class, 'email', ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->required(fn($record) => $record === null) // required only on create
                    ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                    ->maxLength(255),

                Select::make('roles')
                    ->label('Roles')
                    ->relationship('roles', 'name')
                    ->options(Role::pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->multiple()   // ✅ Fixes the "Array to string conversion" error
                    ->required(),
            ]);
    }
}
