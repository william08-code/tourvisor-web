<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Users';
    protected static ?int $navigationSort = 1;

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('id_user', 'desc')
            ->columns([

                Tables\Columns\TextColumn::make('nama')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn ($state) => $state === 'admin' ? 'danger' : 'primary'),

                Tables\Columns\TextColumn::make('tanggal_daftar')
                    ->label('Registered At')
                    ->date('d M Y')
                    ->sortable(),
            ])

            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Delete')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Delete User')
                    ->modalDescription(
                        'Are you sure you want to delete this user? All related data will be removed.'
                    )

                    // 🔒 ADMIN TIDAK BISA HAPUS DIRI SENDIRI & SESAMA ADMIN
                    ->hidden(fn (User $record) =>
                        $record->id_user === Auth::id() ||
                        $record->role === 'admin'
                    ),
            ])

            // NO BULK ACTIONS
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}
